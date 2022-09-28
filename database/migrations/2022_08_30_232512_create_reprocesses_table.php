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
        Schema::create('reprocesses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_production');
            $table->bigInteger('id_label');
            $table->bigInteger('id_share_line');
            $table->bigInteger('no_bagian');
            $table->bigInteger('no_urut');
            $table->string('produk_bahan_baku');
            $table->float('berat_bruto_reproses', 10, 2);
            $table->float('berat_keranjang_reproses', 10, 2);
            $table->float('berat_netto_reproses', 10, 2);
            $table->float('susut_reproses', 10, 2)->nullable();
            $table->integer('total_reproses')->nullable();
            $table->integer('transfer_finish_sorting')->nullable();
            $table->integer('transfer_reject_sorting')->nullable();
            $table->integer('status_sorting');
            /* $table->string('label_reproses')->nullable();
            $table->string('label_reproses_barcode')->nullable(); */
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
        Schema::dropIfExists('reprocesses');
    }
};
