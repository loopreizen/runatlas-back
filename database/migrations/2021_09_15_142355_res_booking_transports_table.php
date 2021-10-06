<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResBookingTransportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_transports', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('res_booking_core_uuid')->references('uuid')->on('res_booking_cores')->onDelete('cascade');
            $table->foreignUuid('res_booking_traveler_uuid')->references('uuid')->on('res_booking_travelers');
            $table->foreignId('arrangement_airport_pivot_id')->references('id')->on('arrangement_airport');
            $table->integer('price')->nullable();
            $table->integer('transfer_price')->nullable();
            $table->string('organizer')->nullable();
            $table->string('base_haven')->nullable();
            $table->string('foreign_haven')->nullable();
            $table->datetime('departure_from_date')->nullable();
            $table->datetime('departure_till_date')->nullable();
            $table->datetime('homecoming_from_date')->nullable();
            $table->datetime('homecoming_till_date')->nullable();
            $table->boolean('transfer_included')->default(false);
            $table->boolean('transfer_optional')->default(false);
            $table->boolean('want_transfer')->default(false);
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
        Schema::dropIfExists('res_booking_transports');
    }
}
