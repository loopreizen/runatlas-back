<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->string('code', 24)->unique();
            $table->uuid('arrangement_uuid');
            $table->uuid('arrangement_hotel_uuid');
            $table->uuid('arrangement_airport_uuid')->nullable();
            $table->integer('traveler_count');
            $table->integer('adults');
            $table->integer('children')->default(0);
            $table->string('title', 20)->nullable();
            $table->string('first_name', 50)->nullable();
            $table->string('last_name', 50)->nullable();
            $table->string('address', 100)->nullable();
            $table->string('zipcode', 20)->nullable();
            $table->string('city', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('ice_title', 20)->nullable();
            $table->string('ice_first_name', 50)->nullable();
            $table->string('ice_last_name', 50)->nullable();
            $table->string('ice_phone', 30)->nullable();
            $table->json('bibs')->nullable();
            $table->json('insurance')->nullable();
            $table->longText('comments')->nullable();
            $table->boolean('mail_send')->nullable();
            $table->boolean('completed')->nullable();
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
        Schema::dropIfExists('bookings');
    }
}
