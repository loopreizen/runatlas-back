<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLibraryToArrangementDistance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangement_distance', function (Blueprint $table) {
            $table->uuid('library_uuid')->nullable()->after('distance_uuid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangement_distance', function (Blueprint $table) {
            $table->dropColumn('library_uuid');
        });
    }
}
