<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusExpansionsToArrangements extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangements', function (Blueprint $table) {
            $table->boolean('cancelled')->after('sold_out')->default(false);
            $table->boolean('limited')->after('cancelled')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangements', function (Blueprint $table) {
            $table->dropColumn('cancelled');
            $table->dropColumn('limited');
        });
    }
}
