<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPivotIdsBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function(Blueprint $table){
            $table->integer('hotel_pivot_id')->length(20)->after('arrangement_hotel_uuid')->nullable();
            $table->integer('airport_pivot_id')->length(20)->after('arrangement_airport_uuid')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function(Blueprint $table){
            $table->dropColumn('hotel_pivot_id');
            $table->dropColumn('airport_pivot_id');
        });
    }
}
