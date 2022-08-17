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
            $table->float('berat_bruto', 10, 2);
            $table->float('berat_sak', 10, 2);
            $table->float('berat_netto', 10, 2);
            $table->string('label_detail')->nullable();
            $table->string('label_detail_barcode')->nullable();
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
        Schema::dropIfExists('label_details');
    }
};
