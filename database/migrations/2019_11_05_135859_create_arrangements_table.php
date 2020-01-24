<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArrangementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arrangements', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->uuid('destination_uuid');
            $table->uuid('library_uuid')->nullable();
            $table->string('type')->nullable();
            $table->date('departure_date')->nullable();
            $table->date('homecoming_date')->nullable();
            $table->date('bookable_from_date')->nullable();
            $table->date('bookable_till_date')->nullable();
            $table->integer('duration')->nullable();
            $table->json('day_by_day')->nullable();
            $table->softDeletesTz();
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
        Schema::dropIfExists('arrangements');
    }
}
