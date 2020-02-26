<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAmbassadorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ambassadors', function(Blueprint $table){
            $table->dropColumn('short_bio');

            $table->json('socials')->after('images')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ambassadors', function(Blueprint $table){
            $table->dropColumn('socials');

            $table->text('short_bio')->after('library_uuid')->nullable();
        });
    }
}
