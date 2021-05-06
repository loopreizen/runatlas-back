<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFlightNumbersArrangementAirportTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangement_airport', function(Blueprint $table){
            $table->string('flight_number')->after('bas_supplier')->nullable();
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
            $table->dropColumn('flight_number');
        });
    }
}
