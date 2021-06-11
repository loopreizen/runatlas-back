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
        Schema::create('allotment_hotel_rooms', function (Blueprint $table) 
        {
            $table->id();
            $table->uuid('hotel_uuid');
            $table->string('bas_supplier')->nullable();
            $table->integer('total');
            $table->integer('booked')->nullable()->default(0);
            $table->string('type');
            $table->dateTime('from');
            $table->dateTime('till');
            $table->double('price')->nullable();
            $table->double('single_room_fee')->nullable();
            $table->double('profit')->nullable();
            $table->boolean('sold_out')->default(false);
            $table->boolean('limited')->default(false);
            $table->softDeletesTz();
            $table->timestamps();
        });

        Schema::create('allotment_events', function(Blueprint $table)
        {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->uuid('distance_uuid');
            $table->string('bas_supplier')->nullable();
            $table->integer('total');
            $table->integer('booked')->nullable()->default(0);
            $table->date('event_date');
            $table->double('price')->nullable();
            $table->double('profit')->nullable();
            $table->string('edition')->nullable();
            $table->boolean('sold_out')->default(false);
            $table->boolean('limited')->default(false);
            $table->softDeletesTz();
            $table->timestamps();
        });

        Schema::create('allotment_flight_plans', function (Blueprint $table) 
        {
            $table->id();
            $table->unsignedBigInteger('flight_plan_id');
            $table->string('bas_supplier')->nullable();
            $table->integer('total');
            $table->integer('booked')->nullable()->default(0);
            $table->double('price')->nullable();
            $table->double('profit')->nullable();
            $table->boolean('sold_out')->default(false);
            $table->boolean('limited')->default(false);
            $table->softDeletesTz();
            $table->timestamps();
        });

        Schema::create('trip_allotment_hotel_room', function (Blueprint $table)
        {
            $table->id();
            $table->unsignedBigInteger('trip_id');
            $table->unsignedBigInteger('allotment_hotel_room_id');
            $table->timestamps();
        });

        Schema::create('trip_allotment_event', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id');
            $table->unsignedBigInteger('allotment_event_id');
            $table->timestamps();
        });

        Schema::create('trip_allotment_flight_plan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id');
            $table->unsignedBigInteger('allotment_flight_plan_id');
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
        Schema::dropIfExists('allotment_hotel_rooms');
        Schema::dropIfExists('allotment_events');
        Schema::dropIfExists('allotment_flight_plans');

        Schema::dropIfExists('trip_allotment_hotel_room');
        Schema::dropIfExists('trip_allotment_event');
        Schema::dropIfExists('trip_allotment_flight_plan');
    }
}
