<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResBookingBibOnlyPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('res_booking_bib_only_payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('res_booking_bib_only_uuid');
            $table->string('mollie_id')->length(40);
            $table->double('amount');
            $table->string('status')->length(30)->default('open');
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('expires_at')->nullable();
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
        Schema::dropIfExists('res_booking_bib_only_payments');
    }
}
