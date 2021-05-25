<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAllotmentFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangements', function(Blueprint $table){
            $table->integer('allotment_total')->after('allotment')->default(0)->nullable();
            $table->integer('allotment_booked')->after('allotment_total')->default(0)->nullable();
            $table->boolean('airtrade_api_active')->after('no_date_known')->default(0);
        });

        Schema::table('arrangement_airport', function (Blueprint $table) {
            $table->boolean('allotment')->after('sold_out')->default(0);
            $table->integer('allotment_total')->after('allotment')->default(0)->nullable();
            $table->integer('allotment_booked')->after('allotment_total')->default(0)->nullable();
        });

        Schema::table('arrangement_hotel', function (Blueprint $table) {
            $table->boolean('allotment')->after('on_request')->default(0);
            $table->integer('allotment_total')->after('allotment')->default(0)->nullable();
            $table->integer('allotment_booked')->after('allotment_total')->defualt(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangements', function (Blueprint $table) {
            $table->dropColumn('allotment_total');
            $table->dropColumn('allotment_booked');
            $table->dropColumn('airtrade_api_active');
        });

        Schema::table('arrangement_airport', function (Blueprint $table) {
            $table->dropColumn('allotment');
            $table->dropColumn('allotment_total');
            $table->dropColumn('allotment_booked');       
        });

        Schema::table('arrangement_hotel', function (Blueprint $table) {
            $table->dropColumn('allotment');
            $table->dropColumn('allotment_total');
            $table->dropColumn('allotment_booked');
        });
    }
}
