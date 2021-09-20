<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResBookingBibsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_bibs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('res_booking_core_uuid')->references('uuid')->on('res_booking_cores')->onDelete('cascade');
            $table->foreignUuid('arrangement_uuid')->references('uuid')->on('arrangements');
            $table->uuid('res_booking_traveler_uuid')->nullable();
            $table->double('price');
            $table->softDeletes();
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
        Schema::dropIfExists('res_booking_bibs');
    }
}
