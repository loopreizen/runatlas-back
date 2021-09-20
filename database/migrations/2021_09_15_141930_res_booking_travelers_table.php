<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResBookingTravelersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_travelers', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->foreignUuid('res_booking_core_uuid')->references('uuid')->on('res_booking_cores')->onDelete('cascade');

            // Booking info
            $table->boolean('leader')->default(false);

            // Personal info
            $table->string('title')->length(15)->nullable();
            $table->string('first_name')->length(100)->nullable();
            $table->string('last_name')->length(100)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            // Racer info
            $table->string('nickname')->length(100)->nullable();
            $table->time('finish_time')->nullable();
            $table->string('shirt_size')->length(15)->nullable();
            $table->double('subtotal')->nullable();
            $table->double('truetotal')->nullable();

            // Timestamps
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
        Schema::dropIfExists('res_booking_travelers');
    }
}
