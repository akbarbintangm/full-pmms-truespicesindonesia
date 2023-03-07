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
        Schema::create('shipments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('row_excel')->nullable();
            $table->date('date_shipment');
            $table->string('reference_number');
            $table->string('passport_number');
            $table->bigInteger('id_product_1')->nullable();
            $table->integer('total_product_1')->nullable();
            $table->bigInteger('id_product_2')->nullable();
            $table->integer('total_product_2')->nullable();
            $table->bigInteger('id_product_3')->nullable();
            $table->integer('total_product_3')->nullable();
            $table->bigInteger('id_product_4')->nullable();
            $table->integer('total_product_4')->nullable();
            $table->bigInteger('id_product_5')->nullable();
            $table->integer('total_product_5')->nullable();
            $table->bigInteger('id_product_6')->nullable();
            $table->integer('total_product_6')->nullable();
            $table->bigInteger('id_product_7')->nullable();
            $table->integer('total_product_7')->nullable();
            $table->bigInteger('id_product_8')->nullable();
            $table->integer('total_product_8')->nullable();
            $table->bigInteger('id_product_9')->nullable();
            $table->integer('total_product_9')->nullable();
            $table->bigInteger('id_product_10')->nullable();
            $table->integer('total_product_10')->nullable();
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
        Schema::dropIfExists('shipments');
    }
};
