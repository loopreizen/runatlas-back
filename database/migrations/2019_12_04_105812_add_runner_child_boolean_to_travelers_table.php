<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRunnerChildBooleanToTravelersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('travelers', function (Blueprint $table) {
            $table->boolean('child')->after('leader')->nullable()->default(0);
            $table->boolean('runner')->after('child')->nullable()->default(0);
            $table->string('address', 100)->after('date_of_birth')->nullable();
            $table->string('zipcode', 20)->after('address')->nullable();
            $table->string('city', 50)->after('zipcode')->nullable();
            $table->string('shirt_size')->after('finish_time')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('travelers', function (Blueprint $table) {
            $table->dropColumn('child');
            $table->dropColumn('runner');
            $table->dropColumn('address');
            $table->dropColumn('zipcode');
            $table->dropColumn('city');
            $table->dropColumn('shirt_size');
        });
    }
}
