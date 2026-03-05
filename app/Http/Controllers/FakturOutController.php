<?php

namespace App\Http\Controllers;

use App\Models\FakturOut;
use App\Models\FakturOutItem;
use App\Services\N8NService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class FakturOutController extends Controller
{
    protected $n8nService;

    public function __construct(N8NService $n8nService)
    {
        $this->n8nService = $n8nService;
    }

    public function uploadForm()
    {
        return view('faktur_out.upload');
    }

    /**
     * Upload file + NPWP to N8N webhook for OCR → PJAP VAT Out creation
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'npwp' => 'required|string|min:10|max:20',
        ], [
            'file.required' => 'File faktur wajib diupload',
            'file.mimes'    => 'Format file harus JPG, JPEG, PNG, atau PDF',
            'file.max'      => 'Ukuran file maksimal 10MB',
            'npwp.required' => 'NPWP wajib diisi',
            'npwp.min'      => 'NPWP minimal 10 karakter',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => collect($validator->errors()->all())->map(fn($msg) => [
                    'reason'  => 'Validasi',
                    'message' => $msg,
                ])->toArray(),
            ], 422);
        }

        try {
            $file = $request->file('file');
            $npwp = preg_replace('/[^0-9]/', '', $request->input('npwp'));

            $result = $this->n8nService->createVatOut($file, $npwp);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal membuat Faktur Keluaran',
                    'errors'  => $result['errors'] ?? [[
                        'reason'  => 'N8N Error',
                        'message' => 'Terjadi kesalahan saat memproses',
                    ]],
                ], $result['code'] ?? 500);
            }

            $userName = Auth::user() ? Auth::user()->name : 'guest';

            \App\Services\ActivityLogger::log('create_vat_out', 'Membuat faktur keluaran via OCR', [
                'npwp'       => $npwp,
                'file_name'  => $file->getClientOriginalName(),
                'created_by' => $userName,
            ]);

            // Unwrap n8n response: could be array, nested in 'data', or flat
            $n8nData = $result['data'] ?? null;
            Log::info('Raw N8N createVatOut response structure', [
                'type'       => gettype($n8nData),
                'is_array'   => is_array($n8nData),
                'keys'       => is_array($n8nData) ? array_keys($n8nData) : null,
                'full_data'  => $n8nData,
            ]);

            // If n8n returned an indexed array (e.g. [{...}]), unwrap first element
            if (is_array($n8nData) && isset($n8nData[0]) && is_array($n8nData[0])) {
                $n8nData = $n8nData[0];
            }

            $message = 'Faktur Keluaran berhasil dibuat!';
            if (is_array($n8nData)) {
                $message = $n8nData['message'] ?? $message;
            }

            // Unwrap nested 'data' sub-object (PJAP wraps actual faktur data inside 'data' key)
            // Same pattern as changeStatus() method
            $returnData = $n8nData;
            if (is_array($n8nData) && isset($n8nData['data']) && is_array($n8nData['data'])) {
                $returnData = $n8nData['data'];
                Log::info('Unwrapped nested data from n8n response', ['keys' => array_keys($returnData)]);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data'    => $returnData,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Upload Faktur Out Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses upload',
                'errors'  => [[
                    'reason'  => 'Kesalahan Server',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ], 500);
        }
    }

    public function index(Request $request)
    {
        $query = FakturOut::with(['user', 'uploader', 'actionBy', 'items']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status_faktur', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_faktur', 'like', "%{$search}%")
                    ->orWhere('npwp_penjual', 'like', "%{$search}%")
                    ->orWhere('npwp_pembeli', 'like', "%{$search}%")
                    ->orWhere('nama_pembeli', 'like', "%{$search}%")
                    ->orWhere('referensi', 'like', "%{$search}%");
            });
        }

        if ($request->has('uploaded_by') && $request->uploaded_by != '') {
            $query->where('uploaded_by', $request->uploaded_by);
        }

        if ($request->has('action_by') && $request->action_by != '') {
            $query->where('action_by_user_id', $request->action_by);
        }

        $perPage = $request->get('per_page', '5');
        if ($perPage === 'all') {
            $fakturs = $query->orderBy('created_at', 'desc')->get();
            $fakturs = new \Illuminate\Pagination\LengthAwarePaginator(
                $fakturs,
                $fakturs->count(),
                $fakturs->count(),
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $fakturs = $query->orderBy('created_at', 'desc')->paginate((int)$perPage);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $fakturs
            ]);
        }

        $draftCount    = FakturOut::where('status_faktur', 'DRAFT')->count();
        $uploadedCount = FakturOut::where('status_faktur', 'UPLOADED')->count();
        $totalCount    = FakturOut::count();

        return view('faktur_out.index', compact('fakturs', 'draftCount', 'uploadedCount', 'totalCount'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $data = $request->input('data');
            $userId   = Auth::check() ? Auth::id() : null;
            $userName = Auth::user() ? Auth::user()->name : 'guest';

            // Parse tanggal faktur
            $tanggalFaktur = null;
            if (!empty($data['tanggalFaktur'])) {
                try {
                    $tanggalFaktur = \Carbon\Carbon::parse($data['tanggalFaktur']);
                } catch (\Exception $e) {
                    $tanggalFaktur = null;
                }
            }

            // Parse tanggal approval
            $tanggalApproval = null;
            if (!empty($data['tanggalApproval'])) {
                try {
                    $tanggalApproval = \Carbon\Carbon::parse($data['tanggalApproval']);
                } catch (\Exception $e) {
                    $tanggalApproval = null;
                }
            }

            $fakturOut = FakturOut::create([
                'user_id'                  => $userId,
                'coretax_id'               => $data['id'] ?? null,
                'internal_id'              => $data['internal_id'] ?? null,
                'fg_uang_muka'             => $data['fgUangMuka'] ?? false,
                'fg_pelunasan'             => $data['fgPelunasan'] ?? false,
                'detail_transaksi'         => $data['detailTransaksi'] ?? null,
                'id_keterangan_tambahan'   => $data['idKeteranganTambahan'] ?? null,
                'keterangan_tambahan'      => $data['keteranganTambahan'] ?? null,
                'masa_pajak'               => $data['masaPajak'] ?? null,
                'tahun_pajak'              => $data['tahunPajak'] ?? null,
                'ref_doc'                  => $data['refDoc'] ?? null,
                'referensi'                => $data['referensi'] ?? null,
                'npwp_penjual'             => $data['npwpPenjual'] ?? null,
                'nama_toko_penjual'        => $data['namaTokoPenjual'] ?? null,
                'npwp_pembeli'             => $data['npwpPembeli'] ?? null,
                'id_lain_pembeli'          => $data['idLainPembeli'] ?? null,
                'kd_negara_pembeli'        => $data['kdNegaraPembeli'] ?? null,
                'nik_pasp_pembeli'         => $data['nikPaspPembeli'] ?? null,
                'nama_pembeli'             => $data['namaPembeli'] ?? null,
                'tku_pembeli'              => $data['tkuPembeli'] ?? null,
                'alamat_pembeli'           => $data['alamatPembeli'] ?? null,
                'email_pembeli'            => $data['emailPembeli'] ?? null,
                'jumlah_uang_muka'         => $data['jumlahUangMuka'] ?? 0,
                'total_dpp'                => $data['totalDpp'] ?? 0,
                'total_dpp_lain'           => $data['totalDppLain'] ?? 0,
                'total_ppn'                => $data['totalPpn'] ?? 0,
                'total_ppnbm'              => $data['totalPpnbm'] ?? 0,
                'tempat_penandatangan'     => $data['tempatPenandatangan'] ?? null,
                'nomor_faktur'             => $data['nomorFaktur'] ?? null,
                'tanggal_faktur'           => $tanggalFaktur,
                'nomor_faktur_diganti'     => $data['nomorFakturDiganti'] ?? null,
                'id_faktur'                => $data['idFaktur'] ?? null,
                'status_faktur'            => 'DRAFT',
                'approval_sign'            => $data['approvalSign'] ?? null,
                'tanggal_approval'         => $tanggalApproval,
                'kode_approval'            => $data['kodeApproval'] ?? null,
                'fg_pengganti'             => $data['fgPengganti'] ?? null,
                'cap_ket_tambahan'         => $data['capKetTambahan'] ?? null,
                'npwp_nik_penandatangan'   => $data['npwpNikPenandatangan'] ?? null,
                'passphrase_penandatangan' => $data['passphrasePenandatangan'] ?? null,
                'coretax_user_id'          => $data['userId'] ?? null,
                'kanal'                    => $data['kanal'] ?? null,
                'revoke_pengganti'         => $data['revokePengganti'] ?? null,
                'cc_email'                 => $data['cc_email'] ?? null,
                'uploaded_by'              => $userId,
            ]);

            // Simpan objekFaktur items
            if (!empty($data['objekFaktur']) && is_array($data['objekFaktur'])) {
                foreach ($data['objekFaktur'] as $item) {
                    FakturOutItem::create([
                        'faktur_out_id'    => $fakturOut->id,
                        'coretax_item_id'  => $item['id'] ?? null,
                        'id_pk_header'     => $item['idPkHeader'] ?? null,
                        'brg_jasa'         => $item['brgJasa'] ?? null,
                        'kd_brg_jasa'      => $item['kdBrgJasa'] ?? null,
                        'nama_brg_jasa'    => $item['namaBrgJasa'] ?? null,
                        'satuan_brg_jasa'  => $item['satuanBrgJasa'] ?? null,
                        'harga_satuan'     => $item['hargaSatuan'] ?? 0,
                        'jml_brg_jasa'     => $item['jmlBrgJasa'] ?? 0,
                        'total_harga'      => $item['totalHarga'] ?? 0,
                        'diskon'           => $item['diskon'] ?? 0,
                        'cek_dpp_lain'     => $item['cekDppLain'] ?? false,
                        'dpp'              => $item['dpp'] ?? 0,
                        'dpp_lain'         => $item['dppLain'] ?? 0,
                        'tarif_ppn'        => $item['tarifPpn'] ?? 0,
                        'ppn'              => $item['ppn'] ?? 0,
                        'tarif_ppnbm'      => $item['tarifPpnbm'] ?? 0,
                        'ppnbm'            => $item['ppnbm'] ?? 0,
                    ]);
                }
            }

            \App\Services\ActivityLogger::log('create_faktur_out', 'Membuat faktur keluar', [
                'faktur_id'     => $fakturOut->id,
                'coretax_id'    => $fakturOut->coretax_id,
                'nama_pembeli'  => $fakturOut->nama_pembeli,
                'status_faktur' => $fakturOut->status_faktur,
                'created_by'    => $userName
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Faktur berhasil disimpan',
                'data'    => $fakturOut->load('items'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Store FakturOut Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan faktur',
                'errors'  => [[
                    'reason'  => 'Kesalahan Server',
                    'message' => 'Cobalah beberapa saat lagi'
                ]]
            ], 500);
        }
    }

    /**
     * Update faktur keluaran via N8N webhook (PUT → vendor lookup → PJAP update)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            $faktur = FakturOut::with('items')->findOrFail($id);
            $data = $request->input('data');
            $userId   = Auth::check() ? Auth::id() : null;
            $userName = Auth::user() ? Auth::user()->name : 'guest';

            // Build PJAP-format payload for N8N update webhook
            $pjapPayload = [
                'internal_id'          => $data['internal_id'] ?? $faktur->internal_id ?? '',
                'fgUangMuka'           => $data['fgUangMuka'] ?? ($faktur->fg_uang_muka ? 'true' : 'false'),
                'fgPelunasan'          => $data['fgPelunasan'] ?? ($faktur->fg_pelunasan ? 'true' : 'false'),
                'nomorFaktur'          => $data['nomorFaktur'] ?? $faktur->nomor_faktur ?? '',
                'nomorFakturDiganti'   => $data['nomorFakturDiganti'] ?? $faktur->nomor_faktur_diganti ?? '',
                'detailTransaksi'      => $data['detailTransaksi'] ?? $faktur->detail_transaksi ?? 'TD.00304',
                'idKeteranganTambahan' => $data['idKeteranganTambahan'] ?? $faktur->id_keterangan_tambahan ?? '',
                'keteranganTambahan'   => $data['keteranganTambahan'] ?? $faktur->keterangan_tambahan ?? '',
                'masaPajak'            => $data['masaPajak'] ?? $faktur->masa_pajak ?? '',
                'tahunPajak'           => $data['tahunPajak'] ?? $faktur->tahun_pajak ?? '',
                'refDoc'               => $data['refDoc'] ?? $faktur->ref_doc ?? '',
                'referensi'            => $data['referensi'] ?? $faktur->referensi ?? '',
                'namaTokoPenjual'      => $data['namaTokoPenjual'] ?? $faktur->nama_toko_penjual ?? '',
                'npwpPembeli'          => $data['npwpPembeli'] ?? $faktur->npwp_pembeli ?? '',
                'idLainPembeli'        => $data['idLainPembeli'] ?? $faktur->id_lain_pembeli ?? '',
                'kdNegaraPembeli'      => $data['kdNegaraPembeli'] ?? $faktur->kd_negara_pembeli ?? '',
                'nikPaspPembeli'       => $data['nikPaspPembeli'] ?? $faktur->nik_pasp_pembeli ?? '',
                'namaPembeli'          => $data['namaPembeli'] ?? $faktur->nama_pembeli ?? '',
                'tkuPembeli'           => $data['tkuPembeli'] ?? $faktur->tku_pembeli ?? '',
                'alamatPembeli'        => $data['alamatPembeli'] ?? $faktur->alamat_pembeli ?? '',
                'emailPembeli'         => $data['emailPembeli'] ?? $faktur->email_pembeli ?? '',
                'keterangan1'          => $data['keterangan1'] ?? '',
                'keterangan2'          => $data['keterangan2'] ?? '',
                'keterangan3'          => $data['keterangan3'] ?? '',
                'keterangan4'          => $data['keterangan4'] ?? '',
                'keterangan5'          => $data['keterangan5'] ?? '',
                'jumlahUangMuka'       => $data['jumlahUangMuka'] ?? number_format((float)$faktur->jumlah_uang_muka, 2, '.', ''),
                'totalDpp'             => $data['totalDpp'] ?? number_format((float)$faktur->total_dpp, 2, '.', ''),
                'totalDppLain'         => $data['totalDppLain'] ?? number_format((float)$faktur->total_dpp_lain, 2, '.', ''),
                'totalPpn'             => $data['totalPpn'] ?? number_format((float)$faktur->total_ppn, 2, '.', ''),
                'totalPpnbm'           => $data['totalPpnbm'] ?? number_format((float)$faktur->total_ppnbm, 2, '.', ''),
                'tanggalFaktur'        => $data['tanggalFaktur'] ?? ($faktur->tanggal_faktur ? $faktur->tanggal_faktur->format('dmY') : ''),
                'fgPengganti'          => $data['fgPengganti'] ?? $faktur->fg_pengganti ?? '0',
                'capKetTambahan'       => $data['capKetTambahan'] ?? $faktur->cap_ket_tambahan ?? '',
                'objekFaktur'          => [],
            ];

            // Add coretax id if exists (required for update)
            if (!empty($data['id']) || !empty($faktur->coretax_id)) {
                $pjapPayload['id'] = $data['id'] ?? $faktur->coretax_id;
            }

            // Build objekFaktur items
            if (!empty($data['objekFaktur']) && is_array($data['objekFaktur'])) {
                foreach ($data['objekFaktur'] as $item) {
                    $pjapPayload['objekFaktur'][] = [
                        'brgJasa'       => $item['brgJasa'] ?? 'BARANG',
                        'kdBrgJasa'     => $item['kdBrgJasa'] ?? '000000',
                        'namaBrgJasa'   => $item['namaBrgJasa'] ?? '',
                        'satuanBrgJasa' => $item['satuanBrgJasa'] ?? 'UM.0001',
                        'hargaSatuan'   => $item['hargaSatuan'] ?? '0.00',
                        'jmlBrgJasa'    => $item['jmlBrgJasa'] ?? '0.00',
                        'totalHarga'    => $item['totalHarga'] ?? '0.00',
                        'diskon'        => $item['diskon'] ?? '0.00',
                        'cekDppLain'    => $item['cekDppLain'] ?? 'false',
                        'dpp'           => $item['dpp'] ?? '0.00',
                        'dppLain'       => $item['dppLain'] ?? '0.00',
                        'tarifPpn'      => $item['tarifPpn'] ?? '12',
                        'ppn'           => $item['ppn'] ?? '0.00',
                        'tarifPpnbm'    => $item['tarifPpnbm'] ?? '0',
                        'ppnbm'         => $item['ppnbm'] ?? '0',
                        'fgPmk'         => $item['fgPmk'] ?? '',
                    ];
                }
            }

            // Send to N8N update webhook
            $result = $this->n8nService->updateVatOut($pjapPayload);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal mengupdate Faktur Keluaran',
                    'errors'  => $result['errors'] ?? [[
                        'reason'  => 'N8N Error',
                        'message' => 'Terjadi kesalahan saat memproses',
                    ]],
                ], $result['code'] ?? 500);
            }

            // Update local database
            DB::beginTransaction();

            // Parse tanggal faktur
            $tanggalFaktur = null;
            if (!empty($data['tanggalFaktur'])) {
                try {
                    $tanggalFaktur = \Carbon\Carbon::parse($data['tanggalFaktur']);
                } catch (\Exception $e) {
                    $tanggalFaktur = $faktur->tanggal_faktur;
                }
            }

            $faktur->update([
                'internal_id'              => $data['internal_id'] ?? $faktur->internal_id,
                'fg_uang_muka'             => $data['fgUangMuka'] ?? $faktur->fg_uang_muka,
                'fg_pelunasan'             => $data['fgPelunasan'] ?? $faktur->fg_pelunasan,
                'detail_transaksi'         => $data['detailTransaksi'] ?? $faktur->detail_transaksi,
                'id_keterangan_tambahan'   => $data['idKeteranganTambahan'] ?? $faktur->id_keterangan_tambahan,
                'keterangan_tambahan'      => $data['keteranganTambahan'] ?? $faktur->keterangan_tambahan,
                'masa_pajak'               => $data['masaPajak'] ?? $faktur->masa_pajak,
                'tahun_pajak'              => $data['tahunPajak'] ?? $faktur->tahun_pajak,
                'ref_doc'                  => $data['refDoc'] ?? $faktur->ref_doc,
                'referensi'                => $data['referensi'] ?? $faktur->referensi,
                'npwp_pembeli'             => $data['npwpPembeli'] ?? $faktur->npwp_pembeli,
                'id_lain_pembeli'          => $data['idLainPembeli'] ?? $faktur->id_lain_pembeli,
                'kd_negara_pembeli'        => $data['kdNegaraPembeli'] ?? $faktur->kd_negara_pembeli,
                'nik_pasp_pembeli'         => $data['nikPaspPembeli'] ?? $faktur->nik_pasp_pembeli,
                'nama_pembeli'             => $data['namaPembeli'] ?? $faktur->nama_pembeli,
                'tku_pembeli'              => $data['tkuPembeli'] ?? $faktur->tku_pembeli,
                'alamat_pembeli'           => $data['alamatPembeli'] ?? $faktur->alamat_pembeli,
                'email_pembeli'            => $data['emailPembeli'] ?? $faktur->email_pembeli,
                'jumlah_uang_muka'         => $data['jumlahUangMuka'] ?? $faktur->jumlah_uang_muka,
                'total_dpp'                => $data['totalDpp'] ?? $faktur->total_dpp,
                'total_dpp_lain'           => $data['totalDppLain'] ?? $faktur->total_dpp_lain,
                'total_ppn'                => $data['totalPpn'] ?? $faktur->total_ppn,
                'total_ppnbm'              => $data['totalPpnbm'] ?? $faktur->total_ppnbm,
                'tanggal_faktur'           => $tanggalFaktur ?? $faktur->tanggal_faktur,
                'fg_pengganti'             => $data['fgPengganti'] ?? $faktur->fg_pengganti,
                'cap_ket_tambahan'         => $data['capKetTambahan'] ?? $faktur->cap_ket_tambahan,
                'action_by_user_id'        => $userId,
            ]);

            // Update items if provided
            if (!empty($data['objekFaktur']) && is_array($data['objekFaktur'])) {
                // Delete old items and recreate
                $faktur->items()->delete();
                foreach ($data['objekFaktur'] as $item) {
                    FakturOutItem::create([
                        'faktur_out_id'    => $faktur->id,
                        'coretax_item_id'  => $item['id'] ?? null,
                        'id_pk_header'     => $item['idPkHeader'] ?? null,
                        'brg_jasa'         => $item['brgJasa'] ?? null,
                        'kd_brg_jasa'      => $item['kdBrgJasa'] ?? null,
                        'nama_brg_jasa'    => $item['namaBrgJasa'] ?? null,
                        'satuan_brg_jasa'  => $item['satuanBrgJasa'] ?? null,
                        'harga_satuan'     => $item['hargaSatuan'] ?? 0,
                        'jml_brg_jasa'     => $item['jmlBrgJasa'] ?? 0,
                        'total_harga'      => $item['totalHarga'] ?? 0,
                        'diskon'           => $item['diskon'] ?? 0,
                        'cek_dpp_lain'     => $item['cekDppLain'] ?? false,
                        'dpp'              => $item['dpp'] ?? 0,
                        'dpp_lain'         => $item['dppLain'] ?? 0,
                        'tarif_ppn'        => $item['tarifPpn'] ?? 0,
                        'ppn'              => $item['ppn'] ?? 0,
                        'tarif_ppnbm'      => $item['tarifPpnbm'] ?? 0,
                        'ppnbm'            => $item['ppnbm'] ?? 0,
                    ]);
                }
            }

            \App\Services\ActivityLogger::log('update_faktur_out', 'Mengupdate faktur keluar via N8N', [
                'faktur_id'     => $faktur->id,
                'coretax_id'    => $faktur->coretax_id,
                'nama_pembeli'  => $faktur->nama_pembeli,
                'updated_by'    => $userName,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $result['data']['message'] ?? 'Faktur Keluaran berhasil diupdate!',
                'data'    => $faktur->load('items'),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur tidak ditemukan',
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update FakturOut Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate faktur',
                'errors'  => [[
                    'reason'  => 'Kesalahan Server',
                    'message' => 'Cobalah beberapa saat lagi',
                ]]
            ], 500);
        }
    }

    public function changeStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:UPLOADED,DRAFT'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => [[
                    'reason'  => 'Validasi',
                    'message' => 'Status tidak valid'
                ]]
            ], 422);
        }

        try {
            $faktur = FakturOut::with('items')->findOrFail($id);
            $newStatus = $request->status;

            // Validasi logika: DRAFT -> UPLOADED (upload), UPLOADED -> DRAFT (cancel)
            if ($newStatus === 'UPLOADED' && $faktur->status_faktur !== 'DRAFT') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya faktur dengan status DRAFT yang dapat di-upload',
                    'errors'  => [[
                        'reason'  => 'Invalid Status',
                        'message' => 'Faktur harus berstatus DRAFT untuk di-upload'
                    ]]
                ], 422);
            }

            if ($newStatus === 'DRAFT' && $faktur->status_faktur !== 'UPLOADED') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya faktur dengan status UPLOADED yang dapat di-cancel',
                    'errors'  => [[
                        'reason'  => 'Invalid Status',
                        'message' => 'Faktur harus berstatus UPLOADED untuk di-cancel'
                    ]]
                ], 422);
            }

            // Call N8N webhook berdasarkan aksi
            if ($newStatus === 'UPLOADED') {
                // Upload to Coretax via N8N
                $webhookData = [
                    'id'                    => $faktur->coretax_id,
                    'npwp'                  => $faktur->npwp_penjual,
                    'tempatPenandatangan'   => $faktur->tempat_penandatangan ?? '',
                    'npwpNikPenandatangan'  => $faktur->npwp_nik_penandatangan ?? '',
                ];

                $result = $this->n8nService->uploadFakturOut($webhookData);
            } else {
                // Cancel via N8N
                $webhookData = [
                    'npwpPenjual'  => $faktur->npwp_penjual,
                    'nomorFaktur'  => $faktur->nomor_faktur,
                    'idFaktur'     => $faktur->id_faktur ?? '',
                    'id'           => $faktur->coretax_id,
                ];

                $result = $this->n8nService->cancelFakturOut($webhookData);
            }

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to change status',
                    'errors'  => $result['errors'] ?? [[
                        'reason'  => 'Kesalahan Jaringan',
                        'message' => 'Cobalah beberapa saat lagi'
                    ]]
                ], $result['code'] ?? 400);
            }

            DB::beginTransaction();
            $faktur->status_faktur     = $newStatus;
            $userId                    = Auth::check() ? Auth::id() : null;
            $userName                  = Auth::user() ? Auth::user()->name : 'guest';
            $faktur->action_by_user_id = $userId;

            // Update approval data from N8N response if available
            if ($newStatus === 'UPLOADED' && isset($result['data'])) {
                $responseData = $result['data'];
                if (isset($responseData['data'])) {
                    $responseData = $responseData['data'];
                }
                if (!empty($responseData['nomorFaktur'])) {
                    $faktur->nomor_faktur = $responseData['nomorFaktur'];
                }
                if (!empty($responseData['approvalSign'])) {
                    $faktur->approval_sign = $responseData['approvalSign'];
                }
                if (!empty($responseData['tanggalApproval'])) {
                    try {
                        $faktur->tanggal_approval = \Carbon\Carbon::parse($responseData['tanggalApproval']);
                    } catch (\Exception $e) {
                        // ignore
                    }
                }
                if (!empty($responseData['kodeApproval'])) {
                    $faktur->kode_approval = $responseData['kodeApproval'];
                }
            }

            $faktur->save();

            $actionType = $newStatus === 'UPLOADED' ? 'upload_faktur_out' : 'cancel_faktur_out';
            $actionDesc = $newStatus === 'UPLOADED' ? 'Upload faktur keluar ke Coretax' : 'Cancel faktur keluar dari Coretax';

            \App\Services\ActivityLogger::log($actionType, $actionDesc, [
                'faktur_id'    => $faktur->id,
                'coretax_id'   => $faktur->coretax_id,
                'status'       => $newStatus,
                'action_by'    => $userName
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'data'    => $faktur
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('FakturOut Change Status Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status',
                'errors'  => [[
                    'reason'  => 'Kesalahan Server',
                    'message' => 'Cobalah beberapa saat lagi'
                ]]
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $faktur = FakturOut::with(['uploader', 'actionBy', 'items'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data'    => $faktur
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur tidak ditemukan'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $faktur   = FakturOut::findOrFail($id);
            $userName = Auth::user() ? Auth::user()->name : 'guest';

            // If faktur has coretax_id, call N8N delete webhook first
            if (!empty($faktur->coretax_id)) {
                $webhookData = [
                    'npwp' => $faktur->npwp_penjual,
                    'id'   => $faktur->coretax_id,
                ];

                $result = $this->n8nService->deleteVatOut($webhookData);

                if (!$result['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => $result['message'] ?? 'Gagal menghapus faktur dari Coretax',
                        'errors'  => $result['errors'] ?? [[
                            'reason'  => 'N8N Error',
                            'message' => 'Terjadi kesalahan saat menghapus dari Coretax',
                        ]],
                    ], $result['code'] ?? 500);
                }
            }

            \App\Services\ActivityLogger::log('delete_faktur_out', 'Menghapus faktur keluar', [
                'faktur_id'    => $faktur->id,
                'coretax_id'   => $faktur->coretax_id,
                'nama_pembeli' => $faktur->nama_pembeli,
                'deleted_by'   => $userName
            ]);

            $faktur->items()->delete();
            $faktur->delete();

            return response()->json([
                'success' => true,
                'message' => 'Faktur berhasil dihapus'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Delete FakturOut Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus faktur',
                'errors'  => [[
                    'reason'  => 'Kesalahan Server',
                    'message' => 'Cobalah beberapa saat lagi',
                ]]
            ], 500);
        }
    }
}
