<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLocaleShortToLanguageWebProfiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('web_profiles', function (Blueprint $table) {
            $table->string('language', 2)->after('locale_short')->nullable();
            $table->dropColumn('locale_short');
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
            $table->string('locale_short')->after('language');
            $table->dropColumn('language');
        });
    }
}
