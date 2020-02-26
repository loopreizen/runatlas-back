<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLibAndWebprofileToAmbassadors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ambassadors', function (Blueprint $table) {
            $table->uuid('webprofile_uuid')->nullable()->after('url_slug');
            $table->uuid('library_uuid')->nullable()->after('webprofile_uuid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ambassadors', function (Blueprint $table) {
            $table->dropColumn('webprofile_uuid');
            $table->dropColumn('library_uuid');
        });
    }
}
