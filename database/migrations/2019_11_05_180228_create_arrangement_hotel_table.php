<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArrangementHotelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arrangement_hotel', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('arrangement_uuid');
            $table->uuid('hotel_uuid');
            $table->string('price_per_night')->nullable();
            $table->date('bookable_from_date')->nullable();
            $table->date('bookable_till_date')->nullable();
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
        Schema::dropIfExists('arrangement_hotel');
    }
}
