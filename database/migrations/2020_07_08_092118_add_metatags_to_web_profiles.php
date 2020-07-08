<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetatagsToWebProfiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('web_profiles', function (Blueprint $table) {
            $table->string('default_title')->after('url')->nullable();
            $table->string('default_description')->after('default_title')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('web_profiles', function (Blueprint $table) {
            $table->dropColumn('default_title');
            $table->dropColumn('default_description');
        });
    }
}
