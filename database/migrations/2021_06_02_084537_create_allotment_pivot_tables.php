<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllotmentPivotTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   
        Schema::create('allotment_hotel', function (Blueprint $table) 
        {
            $table->id();
            $table->integer('event_id');
            $table->uuid('hotel_uuid');
            $table->integer('total');
            $table->integer('booked')->nullable()->default(0);
            $table->double('price')->nullable();
            $table->double('single_room_fee')->nullable();
            $table->double('profit')->nullable();
            $table->boolean('sold_out')->default(false);
            $table->boolean('limited')->default(false);
            $table->timestamps();
        });

        Schema::create('allotment_flight_plan', function (Blueprint $table) 
        {
            $table->id();
            $table->integer('event_id');
            $table->integer('flight_plan_id');
            $table->integer('total');
            $table->integer('booked')->nullable()->default(0);
            $table->double('price')->nullable();
            $table->double('profit')->nullable();
            $table->boolean('sold_out')->default(false);
            $table->boolean('limited')->default(false);
            $table->timestamps();
        });

        Schema::create('allotment_bib', function(Blueprint $table)
        {
            $table->id();
            $table->integer('event_id');
            $table->integer('bib_id');
            $table->integer('total');
            $table->integer('booked')->nullable()->default(0);
            $table->boolean('sold_out')->default(false);
            $table->boolean('limited')->default(false);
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
        Schema::dropIfExists('allotment_hotel');
        Schema::dropIfExists('allotment_flight_plan');
        Schema::dropIfExists('allotment_bib');
    }
}
