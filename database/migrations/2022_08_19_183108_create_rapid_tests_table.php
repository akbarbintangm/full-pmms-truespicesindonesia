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
        Schema::create('rapid_tests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_pallet_production');
            $table->bigInteger('shift')->nullable();
            $table->float('sample_in', 10, 2)->nullable();
            $table->float('sample_out', 10, 2)->nullable();
            $table->date('date_rapid_test');
            $table->integer('status_rapid_test')->nullable();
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
        Schema::dropIfExists('rapid_tests');
    }
};
