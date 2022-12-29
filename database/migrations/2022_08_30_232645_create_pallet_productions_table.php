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
        Schema::create('pallet_productions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('pallet_code');
            $table->string('pallet_code_barcode')->nullable();
            $table->integer('pallet_content')->nullable();
            $table->integer('status');
            $table->integer('status_sample')->nullable();
            $table->integer('status_methal_detector')->nullable();
            $table->integer('status_rapid_test')->nullable();
            $table->integer('status_racking')->nullable();
            $table->integer('status_authority_product')->nullable();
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
        Schema::dropIfExists('pallet_productions');
    }
};
