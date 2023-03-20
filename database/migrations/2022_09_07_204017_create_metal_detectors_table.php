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
        Schema::create('metal_detectors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_pallet_production');
            $table->date('date_metal_detector');
            $table->bigInteger('id_supervisor');
            $table->bigInteger('shift');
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
        Schema::dropIfExists('metal_detectors');
    }
};
