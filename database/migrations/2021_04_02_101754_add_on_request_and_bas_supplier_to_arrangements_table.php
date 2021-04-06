<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOnRequestAndBasSupplierToArrangementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangements', function (Blueprint $table) {
            $table->boolean('on_request')->after('cancelled')->default(0);
            $table->string('bas_supplier_code')->after('url_slug')->nullable();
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
            $table->dropColumn('on_request');
            $table->dropColumn('bas_supplier_code');
        });
    }
}
