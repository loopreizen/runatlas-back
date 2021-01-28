<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSettingsToWebProfiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('web_profiles', function (Blueprint $table) {
            $table->json('head_navigation')->nullable();
            $table->json('foot_navigation')->nullable();
            $table->json('socials')->nullable();
            $table->string('logo')->nullable();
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
            $table->dropColumn('head_navigation');
            $table->dropColumn('foot_navigation');
            $table->dropColumn('socials');
            $table->dropColumn('logo');
        });
    }
}
