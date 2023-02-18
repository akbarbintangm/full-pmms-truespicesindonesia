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
        Schema::create('plug_sample_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_plug_sample');
            $table->bigInteger('id_ultraviolet');
            $table->string('label_sample');
            $table->string('label_sample_barcode');
            $table->string('label_sample_short');
            $table->string('label_sample_short_barcode');
            $table->string('label_sample_shipment');
            $table->string('label_sample_shipment_barcode');
            $table->integer('no_bagian');
            $table->float('berat_sampel', 10, 2)->nullable();
            $table->float('sampel', 10, 2)->nullable();
            $table->float('hasil_sampel', 10, 2)->nullable();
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
        Schema::dropIfExists('plug_sample_details');
    }
};
