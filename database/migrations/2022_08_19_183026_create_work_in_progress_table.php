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
        Schema::create('work_in_progress', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_pallet_production');
            $table->bigInteger('id_ultraviolet')->nullable();
            $table->integer('total_karung');
            $table->integer('max_contains');
            $table->integer('status_contains');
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
        Schema::dropIfExists('work_in_progress');
    }
};
