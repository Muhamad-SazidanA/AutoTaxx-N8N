<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('faktur_outs', function (Blueprint $table) {
            $table->id();

            // Relasi ke pemilik (user Laravel)
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();

            // Tracking siapa yang upload & siapa yang melakukan aksi terakhir
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->unsignedBigInteger('action_by_user_id')->nullable();

            // Fields dari JSON response Coretax
            $table->string('coretax_id', 50)->nullable()->comment('id dari response coretax');
            $table->string('internal_id', 100)->nullable();
            $table->boolean('fg_uang_muka')->default(false);
            $table->boolean('fg_pelunasan')->default(false);
            $table->string('detail_transaksi', 50)->nullable();
            $table->string('id_keterangan_tambahan', 100)->nullable();
            $table->string('keterangan_tambahan')->nullable();
            $table->string('masa_pajak', 2)->nullable();
            $table->string('tahun_pajak', 4)->nullable();
            $table->string('ref_doc')->nullable();
            $table->string('referensi')->nullable();
            $table->string('npwp_penjual', 30)->nullable()->index();
            $table->string('nama_toko_penjual', 50)->nullable();
            $table->string('npwp_pembeli', 30)->nullable()->index();
            $table->string('id_lain_pembeli', 50)->nullable();
            $table->string('kd_negara_pembeli', 10)->nullable();
            $table->string('nik_pasp_pembeli', 50)->nullable();
            $table->string('nama_pembeli')->nullable();
            $table->string('tku_pembeli', 50)->nullable();
            $table->text('alamat_pembeli')->nullable();
            $table->string('email_pembeli')->nullable();
            $table->decimal('jumlah_uang_muka', 20, 2)->default(0);
            $table->decimal('total_dpp', 20, 2)->default(0);
            $table->decimal('total_dpp_lain', 20, 2)->default(0);
            $table->decimal('total_ppn', 20, 2)->default(0);
            $table->decimal('total_ppnbm', 20, 2)->default(0);
            $table->string('tempat_penandatangan')->nullable();
            $table->string('nomor_faktur', 50)->nullable();
            $table->datetime('tanggal_faktur')->nullable();
            $table->string('nomor_faktur_diganti', 50)->nullable();
            $table->string('id_faktur', 50)->nullable();
            $table->enum('status_faktur', ['DRAFT', 'UPLOADED'])->default('DRAFT')->index();
            $table->string('approval_sign')->nullable();
            $table->datetime('tanggal_approval')->nullable();
            $table->string('kode_approval')->nullable();
            $table->string('fg_pengganti', 5)->nullable();
            $table->string('cap_ket_tambahan')->nullable();
            $table->string('npwp_nik_penandatangan', 30)->nullable();
            $table->string('passphrase_penandatangan')->nullable();
            $table->string('coretax_user_id', 30)->nullable();
            $table->string('kanal', 50)->nullable();
            $table->string('revoke_pengganti')->nullable();
            $table->string('cc_email')->nullable();

            $table->timestamps();

            // Foreign key untuk uploader & action_by
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('action_by_user_id')->references('id')->on('users')->onDelete('set null');

            // Index
            $table->index(['created_at', 'status_faktur']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faktur_outs');
    }
};
