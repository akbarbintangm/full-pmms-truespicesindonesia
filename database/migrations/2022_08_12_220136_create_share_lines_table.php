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
        Schema::create('share_lines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_production');
            $table->bigInteger('id_label');
            $table->string('line');
            $table->bigInteger('id_leader');
            $table->bigInteger('id_user_line');
            $table->bigInteger('id_supervisor');
            $table->bigInteger('shift');
            $table->string('status');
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
        Schema::dropIfExists('share_lines');
    }
};
