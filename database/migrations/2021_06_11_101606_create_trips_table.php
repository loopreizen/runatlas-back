<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->integer('duration');

            $table->boolean('concept')->default(0);
            $table->boolean('default')->default(0);
            $table->boolean('on_request')->default(0);
            $table->boolean('airtrade_api_active')->default(0);

            $table->longText('including')->nullable();
            $table->longText('excluding')->nullable();
            $table->longText('day_by_day')->nullable();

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
        Schema::dropIfExists('trips');
    }
}
