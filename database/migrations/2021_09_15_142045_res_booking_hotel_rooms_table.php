<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResBookingHotelRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_hotel_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('res_booking_core_uuid')->references('uuid')->on('res_booking_cores')->onDelete('cascade');
            $table->foreignUuid('hotel_uuid')->references('uuid')->on('hotels');
            $table->string('room_type');
            $table->double('price_per_person');
            $table->integer('booked_nights');
            $table->double('single_room_fee')->nullable();
            $table->json('travelers')->nullable();
            $table->double('truetotal')->nullable();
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
        Schema::dropIfExists('res_booking_hotel_rooms');
    }
}
