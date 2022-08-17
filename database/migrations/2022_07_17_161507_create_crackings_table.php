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
        Schema::create('crackings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_production');
            $table->bigInteger('id_label');
            $table->bigInteger('no_bagian');
            $table->float('berat_kusam_cracking', 10, 2);
            $table->float('berat_tidak_kusam_cracking', 10, 2);
            $table->float('berat_bruto_tf_cracking', 10, 2);
            $table->float('berat_sak_tf_cracking', 10, 2);
            $table->float('berat_bruto_cracking', 10, 2);
            $table->float('berat_netto_cracking', 10, 2);
            $table->float('berat_bersih_cracking', 10, 2);
            $table->float('susut_cracking', 10, 2);
            $table->string('label_cracking')->nullable();
            $table->string('label_cracking_barcode')->nullable();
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
        Schema::dropIfExists('crackings');
    }
};
