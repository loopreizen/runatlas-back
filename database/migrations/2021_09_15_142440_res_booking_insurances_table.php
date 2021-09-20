<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResBookingInsurancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_insurances', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('res_booking_core_uuid')->references('uuid')->on('res_booking_cores')->onDelete('cascade');
            $table->foreignUuid('res_booking_traveler_uuid')->references('uuid')->on('res_booking_travelers')->onDelete('cascade');
            $table->string('type')->length(50);
            $table->double('subtotal');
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
        Schema::dropIfExists('res_booking_insurances');
    }
}
