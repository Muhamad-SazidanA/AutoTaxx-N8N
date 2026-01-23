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
        Schema::create('fakturs', function (Blueprint $table) {
            $table->id();

            // Relasi ke pemilik faktur (wajib)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Tracking siapa yang upload & siapa yang melakukan aksi terakhir
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->unsignedBigInteger('action_by_user_id')->nullable();
            $table->string('nomor_faktur', 50);
            $table->date('tanggal_faktur');
            $table->string('npwp_penjual', 20)->index();
            $table->string('npwp_pembeli', 20)->index();
            $table->string('nama_penjual')->nullable();
            $table->string('nama_pembeli')->nullable();
            $table->decimal('harga_jual', 20, 2)->default(0);
            $table->decimal('dpp', 20, 2)->default(0);
            $table->decimal('ppn', 20, 2)->default(0);
            $table->decimal('ppnbm', 20, 2)->default(0);
            $table->enum('status_faktur', ['PENDING', 'CREDITED', 'UNCREDITED', 'INVALID'])->default('PENDING')->index();
            $table->string('score', 10)->nullable();
            $table->enum('ocr_source', ['nanonets', 'snapint'])->index();
            $table->json('mismatched_fields')->nullable();
            $table->json('ocr_result')->nullable();
            $table->json('pjap_result')->nullable();
            $table->string('status_faktur_coretax')->nullable();
            $table->string('approval_sign')->nullable();
            $table->text('error_message')->nullable();

            // Informasi file faktur yang diupload
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_mime', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->timestamps();

            // Index & constraint
            $table->unique(['user_id', 'nomor_faktur'], 'fakturs_user_faktur_unique');
            $table->index(['created_at', 'status_faktur']);
        });

        // Foreign key untuk uploader & action_by dipisah agar lebih eksplisit
        Schema::table('fakturs', function (Blueprint $table) {
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('action_by_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fakturs');
    }
};
