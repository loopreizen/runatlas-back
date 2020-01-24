<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FillHotelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hotels', function(Blueprint $table){
            $table->uuid('library_uuid')->after('globalhotelsettings_uuid')->nullable();
            $table->boolean('offline')->default(false)->after('library_uuid')->nullable();
            $table->boolean('concept')->default(false)->after('offline')->nullable();
            $table->boolean('allotment')->default(false)->after('concept')->nullable();
            $table->decimal('stars', 2 , 1)->after('allotment')->nullable();
            $table->longText('description')->after('stars')->nullable();
            $table->longText('including')->after('description')->nullable();
            $table->longText('excluding')->after('including')->nullable();
            $table->json('geo')->after('excluding')->nullable();
            $table->json('images')->after('geo')->nullable();
            $table->json('slider')->after('images')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hotels', function(Blueprint $table){
            $table->dropColumn('library_uuid');
            $table->dropColumn('offline');
            $table->dropColumn('concept');
            $table->dropColumn('allotment');
            $table->dropColumn('stars');
            $table->dropColumn('description');
            $table->dropColumn('including');
            $table->dropColumn('excluding');
            $table->dropColumn('geo');
            $table->dropColumn('images');
            $table->dropColumn('slider');
        });
    }
}
