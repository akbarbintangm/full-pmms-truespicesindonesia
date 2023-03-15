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
        Schema::create('report_download_second_authority_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_authority_product');
            $table->bigInteger('id_report_authority_product');
            $table->bigInteger('number_sack');
            for ($palletNumber = 51; $palletNumber <= 100; $palletNumber++) {
                $table->string('label_pallet_number_'.$palletNumber)->nullable();
            }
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
        Schema::dropIfExists('report_download_second_authority_products');
    }
};
