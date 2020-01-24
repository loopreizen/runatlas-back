<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusesArrangementsDistancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangement_distance', function(Blueprint $table){
            $table->boolean('offline')->after('distance_uuid')->default(false)->nullable();
            $table->boolean('concept')->after('offline')->default(false)->nullable();
            $table->boolean('sold_out')->after('concept')->default(false)->nullable();
            $table->boolean('allotment')->after('sold_out')->default(false)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangement_distance', function(Blueprint $table){
            $table->dropColumn('offline');
            $table->dropColumn('concept');
            $table->dropColumn('sold_out');
            $table->dropColumn('allotment');
        });
    }
}
