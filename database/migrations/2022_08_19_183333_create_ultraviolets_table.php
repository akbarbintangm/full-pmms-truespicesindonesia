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
            $table->bigInteger('id_production');
            $table->bigInteger('id_label');
            $table->bigInteger('id_share_line');
            $table->bigInteger('no_bagian');
            $table->string('produk_bahan_baku');
            $table->float('berat_netto_sorting', 10, 2);
            $table->float('berat_bruto_ultraviolet', 10, 2);
            $table->float('berat_keranjang_ultraviolet', 10, 2);
            $table->float('berat_netto_ultraviolet', 10, 2);
            $table->float('susut_ultraviolet', 10, 2);
            $table->integer('status_sorting');
            $table->integer('status_final')->nullable();
            $table->string('label_ultraviolet')->nullable();
            $table->string('label_ultraviolet_barcode')->nullable();
            $table->integer('status');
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
