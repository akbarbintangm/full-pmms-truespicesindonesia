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
        Schema::create('methal_detector_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_pallet_production')->nullable();
            $table->bigInteger('id_methal_detector');
            $table->bigInteger('id_plug_sample');
            $table->bigInteger('id_plug_sample_detail');
            $table->bigInteger('id_ultraviolet');
            $table->bigInteger('status_sack')->nullable();
            $table->bigInteger('status_sample')->nullable();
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
        Schema::dropIfExists('methal_detector_details');
    }
};
