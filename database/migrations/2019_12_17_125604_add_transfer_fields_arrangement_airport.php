<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransferFieldsArrangementAirport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangement_airport', function(Blueprint $table){
            $table->boolean('transfer_included')->after('sold_out')->default(false);
            $table->boolean('transfer_optional')->after('transfer_included')->default(false);
            $table->double('transfer_price')->after('price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('arrangement_airport', function(Blueprint $table){
            $table->dropColumn('transfer_included');
            $table->dropColumn('transfer_optional');
            $table->dropColumn('transfer_price');
        });
    }
}
