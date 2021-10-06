<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResBookingBibOnliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_bib_onlies', function (Blueprint $table) {
            $table->uuid('uuid')->primary();

            # Reservation info
            $table->string('arrangement_uuid')->nullable();
            $table->string('code')->length(25);

            # Contact info
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            # Request details
            $table->integer('park_access_adults')->nullable();
            $table->float('park_access_adult_price')->nullable();
            $table->integer('park_access_kids')->nullable();
            $table->float('park_access_kid_price')->nullable();
            $table->json('bibs')->nullable();
            $table->float('price_total')->nullable();

            # Extra information
            $table->text('comments')->nullable();
            $table->boolean('wants_newsletter')->default(false);

            # Statuses
            $table->boolean('paid')->default(false);
            $table->boolean('mail_send')->default(false);
            $table->boolean('completed')->default(false);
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
        Schema::dropIfExists('res_booking_bib_onlies');
    }
}
