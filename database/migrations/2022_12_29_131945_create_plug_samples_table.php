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
        Schema::create('plug_samples', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('shift')->nullable();
            $table->bigInteger('id_production')->nullable();
            $table->bigInteger('id_label')->nullable();
            $table->date('date_sample');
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
        Schema::dropIfExists('plug_samples');
    }
};
