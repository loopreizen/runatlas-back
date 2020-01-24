<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArrangementAirportTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arrangement_airport', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('arrangement_uuid');
            $table->uuid('airport_uuid');
            $table->string('organizer')->nullable();
            $table->double('price')->nullable();
            $table->string('base_haven')->nullable();
            $table->string('foreign_haven')->nullable();
            $table->datetime('departure_from_date')->nullable();
            $table->datetime('departure_till_date')->nullable();
            $table->datetime('homecoming_from_date')->nullable();
            $table->datetime('homecoming_till_date')->nullable();
            $table->text('description')->nullable();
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
        Schema::dropIfExists('arrangement_airport');
    }
}
