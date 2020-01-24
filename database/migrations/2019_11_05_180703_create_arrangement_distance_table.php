<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArrangementDistanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arrangement_distance', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('cleanname')->nullable();
            $table->uuid('arrangement_uuid');
            $table->uuid('distance_uuid');
            $table->double('price')->nullable();
            $table->dateTime('event_date')->nullable();
            $table->date('deadline')->nullable();
            $table->text('intro')->nullable();
            $table->text('including')->nullable();
            $table->text('excluding')->nullable();
            $table->text('pasta')->nullable();
            $table->text('expo')->nullable();
            $table->text('course')->nullable();
            $table->json('geo_start')->nullable();
            $table->json('geo_finish')->nullable();
            $table->json('geo_expo')->nullable();
            $table->json('images')->nullable();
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
        Schema::dropIfExists('arrangement_distance');
    }
}
