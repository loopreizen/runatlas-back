<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResBookingCoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_cores', function (Blueprint $table) {
            // Core information
            $table->uuid('uuid')->primary();
            $table->string('code')->length(25);
            $table->uuid('arrangement_uuid');
            $table->date('departure_date');
            $table->date('homecoming_date');
            $table->integer('duration');
            $table->integer('traveler_count');
            $table->integer('adults');
            $table->integer('kids')->default(0)->nullable();
            $table->integer('babies')->default(0)->nullable();
            $table->double('price_total')->nullable();

            // Info about leader
            $table->string('title')->length(15)->nullable();
            $table->string('first_name')->length(100)->nullable();
            $table->string('last_name')->length(100)->nullable();
            $table->string('address')->nullable();
            $table->string('zipcode')->length(20)->nullable();
            $table->string('city')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            // In case of Emergency
            $table->string('ice_title')->length(15)->nullable();
            $table->string('ice_first_name')->length(100)->nullable();
            $table->string('ice_last_name')->length(100)->nullable();
            $table->string('ice_email')->nullable();
            $table->string('ice_phone')->nullable();

            // Comments
            $table->text('comments')->nullable();

            // Statuses
            $table->boolean('mail_send')->default(false);
            $table->boolean('completed')->default(false);
            $table->integer('booking_version')->default(1);
            $table->boolean('wants_newsletter')->default(false);

            $table->softDeletes();
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('arrangement_uuid')->references('uuid')->on('arrangements');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('res_booking_cores');
    }
}
