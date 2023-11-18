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
        Schema::create('authority_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_authority_product');
            $table->bigInteger('id_racking');
            $table->bigInteger('id_racking_detail');
            $table->bigInteger('id_rapid_test')->nullable();
            $table->bigInteger('id_rapid_test_detail')->nullable();
            $table->bigInteger('id_metal_detector');
            $table->bigInteger('id_metal_detector_detail');
            $table->bigInteger('id_plug_sample');
            $table->bigInteger('id_plug_sample_detail');
            $table->bigInteger('id_ultraviolet');
            $table->integer('status_sack')->nullable();
            $table->integer('status_move');
            $table->integer('status');
            $table->integer('status_lab');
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
        Schema::dropIfExists('authority_product_details');
    }
};
