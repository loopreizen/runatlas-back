<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBasSupplierFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hotels', function(Blueprint $table){
            $table->string('bas_supplier')->after('globalhotelsettings_uuid')->nullable();
        });

        Schema::table('arrangement_airport', function (Blueprint $table) {
            $table->string('bas_supplier')->after('organizer')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('bas_supplier');
        });

        Schema::table('arrangement_airport', function(Blueprint $table){
            $table->dropColumn('bas_supplier');
        });
    }
}
