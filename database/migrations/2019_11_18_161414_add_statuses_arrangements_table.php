<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusesArrangementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangements', function(Blueprint $table){
            $table->boolean('concept')->after('library_uuid')->default(false);
            $table->boolean('offline')->after('concept')->default(false);
            $table->boolean('sold_out')->after('offline')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangements', function(Blueprint $table){
            $table->dropColumns('concept');
            $table->dropColumns('offline');
            $table->dropColumns('sold_out');
        });
    }
}
