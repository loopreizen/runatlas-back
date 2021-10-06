<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBibsOnlyFieldsToArrangementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangements', function (Blueprint $table) {
            $table->boolean('bibs_only_active')->after('airtrade_api_active')->default(false);
            $table->double('bibs_only_runner_price')->after('price')->nullable();
            $table->double('bibs_only_supporter_price')->after('bibs_only_runner_price')->nullable();
            $table->double('bibs_only_kid_supporter_price')->after('bibs_only_supporter_price')->nullable();
            $table->longText('bibs_only_including')->after('event_memory')->nullable();
            $table->longtext('bibs_only_excluding')->after('bibs_only_including')->nullable();
            $table->longText('bibs_only_description')->after('bibs_only_excluding')->nullable();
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
            $table->dropColumn('bibs_only_active');
            $table->dropColumn('bibs_only_runner_price');
            $table->dropColumn('bibs_only_supporter_price');
            $table->dropColumn('bibs_only_kid_supporter_price');
            $table->dropColumn('bibs_only_including');
            $table->dropColumn('bibs_only_excluding');
            $table->dropColumn('bibs_only_description');
        });
    }
}
