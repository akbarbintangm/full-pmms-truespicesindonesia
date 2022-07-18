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
        Schema::create('label_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_label');
            $table->bigInteger('no_bagian');
            $table->integer('berat_bruto');
            $table->integer('berat_sak');
            $table->integer('berat_netto');
            $table->string('label_detail');
            $table->string('label_detail_barcode');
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
        Schema::dropIfExists('label_details');
    }
};
