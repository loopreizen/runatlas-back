<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateArrangementHotelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangement_hotel', function(Blueprint $table){
            $table->dropColumn('price_per_night');
            $table->dropColumn('bookable_from_date');
            $table->dropColumn('bookable_till_date');

            $table->double('price')->nullable()->after('hotel_uuid');
            $table->double('single_room_fee')->nullable()->after('price');
            $table->boolean('sold_out')->default(false)->nullable()->after('single_room_fee');
            $table->boolean('on_request')->default(false)->nullable()->after('sold_out');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangement_hotel', function(Blueprint $table){
            $table->dropColumn('price');
            $table->dropColumn('single_room_fee');
            $table->dropColumn('sold_out');
            $table->dropColumn('on_request');

            $table->string('price_per_night')->nullable()->after('hotel_uuid');
            $table->date('bookable_from_date')->nullable()->after('price_per_night');
            $table->date('bookable_till_date')->nullable()->after('bookable_from_date');
        });
    }
}
