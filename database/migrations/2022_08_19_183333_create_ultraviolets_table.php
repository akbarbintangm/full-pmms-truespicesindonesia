<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ultraviolets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_production')->nullable();
            $table->bigInteger('id_label')->nullable();
            $table->bigInteger('id_share_line')->nullable();
            $table->bigInteger('no_bagian');
            $table->string('produk_bahan_baku');
            $table->float('berat_bruto_ultraviolet', 10, 2);
            $table->float('berat_keranjang_ultraviolet', 10, 2);
            $table->float('berat_netto_ultraviolet', 10, 2);
            $table->float('susut_ultraviolet', 10, 2);
            $table->integer('status_sorting');
            $table->integer('status_final')->nullable();
            $table->float('total_berat', 10, 2)->nullable();
            $table->float('ketentuan_karung', 10, 2)->nullable();
            $table->integer('hasil_bagi_karung')->nullable();
            $table->float('sisa_hasil_berat', 10, 2)->nullable();
            $table->float('sisa_hasil_berat_sh', 10, 2)->nullable();
            $table->bigInteger('produk_awal')->nullable();
            $table->bigInteger('produk_akhir')->nullable();
            $table->integer('metode')->nullable();
            $table->integer('status_ultraviolet');
            $table->string('label_ultraviolet')->nullable();
            $table->string('label_ultraviolet_barcode')->nullable();
            $table->string('label_sample')->nullable();
            $table->integer('status');
            $table->integer('status_sample')->nullable();
            $table->bigInteger('id_plug_sample')->nullable();
            $table->bigInteger('id_plug_sample_detail')->nullable();
            $table->text('note_plug_sample')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ultraviolets');
    }
};
