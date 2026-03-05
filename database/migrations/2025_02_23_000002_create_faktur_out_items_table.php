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
        Schema::create('faktur_out_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faktur_out_id')->constrained('faktur_outs')->cascadeOnDelete();

            // Fields dari objekFaktur array
            $table->string('coretax_item_id', 50)->nullable()->comment('id item dari coretax');
            $table->string('id_pk_header', 50)->nullable();
            $table->string('brg_jasa', 20)->nullable();
            $table->string('kd_brg_jasa', 20)->nullable();
            $table->text('nama_brg_jasa')->nullable();
            $table->string('satuan_brg_jasa', 20)->nullable();
            $table->decimal('harga_satuan', 20, 2)->default(0);
            $table->decimal('jml_brg_jasa', 20, 2)->default(0);
            $table->decimal('total_harga', 20, 2)->default(0);
            $table->decimal('diskon', 20, 2)->default(0);
            $table->boolean('cek_dpp_lain')->default(false);
            $table->decimal('dpp', 20, 2)->default(0);
            $table->decimal('dpp_lain', 20, 2)->default(0);
            $table->decimal('tarif_ppn', 10, 2)->default(0);
            $table->decimal('ppn', 20, 2)->default(0);
            $table->decimal('tarif_ppnbm', 10, 2)->default(0);
            $table->decimal('ppnbm', 20, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faktur_out_items');
    }
};
