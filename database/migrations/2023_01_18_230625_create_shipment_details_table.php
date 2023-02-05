<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shipment_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_shipment');
            $table->bigInteger('id_authority_product')->nullable();
            $table->bigInteger('id_authority_product_detail')->nullable();
            $table->bigInteger('id_racking');
            $table->bigInteger('id_racking_detail');
            $table->bigInteger('id_rapid_test')->nullable();
            $table->bigInteger('id_rapid_test_detail')->nullable();
            $table->bigInteger('id_metal_detector');
            $table->bigInteger('id_metal_detector_detail');
            $table->bigInteger('id_plug_sample');
            $table->bigInteger('id_plug_sample_detail');
            $table->bigInteger('id_ultraviolet');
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
        Schema::dropIfExists('shipment_details');
    }
};
