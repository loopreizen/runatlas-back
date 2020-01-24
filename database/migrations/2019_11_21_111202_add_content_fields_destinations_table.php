<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContentFieldsDestinationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('destinations', function(Blueprint $table){
            $table->uuid('library_uuid')->after('globaldestinationsettings_uuid')->nullable();
            $table->boolean('concept')->after('library_uuid')->nullable()->default(false);
            $table->boolean('offline')->after('concept')->nullable()->default(false);
            $table->longText('description')->after('offline')->nullable();
            $table->json('images')->after('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('destinations', function(Blueprint $table){
            $table->dropColumn('library_uuid');
            $table->dropColumn('concept');
            $table->dropColumn('offline');
            $table->dropColumn('description');
            $table->dropColumn('images');
        });
    }
}
