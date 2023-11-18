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
        Schema::create('work_in_progress_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_work_in_progress');
            $table->bigInteger('id_pallet_production');
            $table->bigInteger('id_ultraviolet');
            $table->string('label_wip')->nullable();
            $table->string('shift')->nullable();
            $table->integer('no_bagian');
            $table->float('sampel', 10, 2);
            $table->float('hasil_sampel', 10, 2);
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
        Schema::dropIfExists('work_in_progress_details');
    }
};
