<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContentFieldsArrangementDistanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangement_distance', function(Blueprint $table){
            $table->longText('description')->after('intro')->nullable();
            $table->text('warming_up')->after('course')->nullable();
            $table->string('weather')->after('warming_up')->nullable();
            $table->time('time_limit')->after('weather')->nullable();
            $table->string('event_memory')->after('time_limit')->nullable();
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
            $table->dropColumn('description');
            $table->dropColumn('warming_up');
            $table->dropColumn('weather');
            $table->dropColumn('time_limit');
            $table->dropColumn('event_memory');
        });
    }
}
