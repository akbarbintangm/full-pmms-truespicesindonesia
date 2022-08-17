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
        Schema::create('production_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_production');
            $table->bigInteger('id_label');
            $table->bigInteger('no_bagian');
            $table->float('berat_bruto_tf', 10, 2);
            $table->float('berat_sak_tf', 10, 2);
            $table->float('berat_netto_tf', 10, 2);
            $table->float('berat_bersih', 10, 2);
            $table->float('susut', 10, 2);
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
        Schema::dropIfExists('production_details');
    }
};
