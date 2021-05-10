<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateFlightNumberFieldsArrangementAirport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangement_airport', function(Blueprint $table){
            $table->string('homecoming_flight_number')->after('flight_number')->nullable();
            $table->renameColumn('flight_number', 'departure_flight_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangement_airport', function (Blueprint $table) {
            $table->dropColumn('homecoming_flight_number');
            $table->renameColumn('departure_flight_number', 'flight_number');
        });
    }
}
