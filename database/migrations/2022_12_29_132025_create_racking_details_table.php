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
        Schema::create('racking_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_pallet_production')->nullable();
            $table->bigInteger('id_pallet_warehouse')->nullable();
            $table->bigInteger('id_racking');
            $table->bigInteger('id_rapid_test')->nullable();
            $table->bigInteger('id_rapid_test_detail')->nullable();
            $table->bigInteger('id_metal_detector')->nullable();
            $table->bigInteger('id_metal_detector_detail')->nullable();
            $table->bigInteger('id_plug_sample');
            $table->bigInteger('id_plug_sample_detail');
            $table->bigInteger('id_ultraviolet');
            $table->bigInteger('status_sack')->nullable();
            $table->bigInteger('status_merge')->nullable();
            $table->bigInteger('id_merger_from_pallet')->nullable();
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
        Schema::dropIfExists('racking_details');
    }
};
