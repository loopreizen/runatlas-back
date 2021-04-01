<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIataDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('iata_data', function (Blueprint $table) {
            $table->id();
            $table->string('ident')->length(10)->unqiue();
            $table->string('type')->nullable();
            $table->string('name')->nullable();
            $table->string('continent')->length(2);
            $table->string('iso_country')->length(2);
            $table->string('iso_region')->length(10);
            $table->string('municipality')->nullable();
            $table->string('gps_code')->nullable();
            $table->string('local_code')->length(10)->nullable();
            $table->string('iata_code')->length(3);
            $table->string('coordinates')->nullable();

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
        Schema::dropIfExists('iata_data');
    }
}
