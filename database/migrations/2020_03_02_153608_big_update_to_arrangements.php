<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BigUpdateToArrangements extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('arrangements', function (Blueprint $table) {
            $table->dropColumn('type');

            $table->uuid('distance_uuid')->after('destination_uuid')->nullable();
            $table->integer('old_id')->after('distance_uuid')->nullable();
            $table->string('old_model')->after('old_id')->nullable();
            $table->string('creation_method')->after('old_model')->nullable();

            $table->string('name')->after('library_uuid')->nullable();
            $table->string('cleanname')->after('name')->nullable();
            $table->string('url_slug')->after('cleanname')->nullable();
            
            $table->boolean('spotlight')->after('sold_out')->default(false);
            $table->boolean('allotment')->after('spotlight')->default(false);
            $table->boolean('no_date_known')->after('allotment')->default(false);

            $table->double('price')->after('no_date_known')->nullable();
            
            $table->date('event_date')->after('bookable_till_date')->nullable();
            $table->time('event_time')->after('event_date')->nullable();
            $table->date('deadline')->after('event_date')->nullable();

            $table->text('intro')->after('duration')->nullable();
            $table->longText('description')->after('intro')->nullable();
            $table->text('including')->after('description')->nullable();
            $table->text('excluding')->after('including')->nullable();
            $table->text('pasta')->after('excluding')->nullable();
            $table->text('expo')->after('pasta')->nullable();
            $table->text('course')->after('expo')->nullable();
            $table->text('warming_up')->after('course')->nullable();
            $table->string('weather')->after('warming_up')->nullable();
            $table->time('time_limit')->after('weather')->nullable();
            $table->string('event_memory')->after('time_limit')->nullable();

            $table->json('geo_start')->after('day_by_day')->nullable();
            $table->json('geo_finish')->after('geo_start')->nullable();
            $table->json('geo_expo')->after('geo_finish')->nullable();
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
            $table->string('type')->after('library_uuid')->nullable();

            $table->dropColumn('distance_uuid');
            $table->dropColumn('old_id');
            $table->dropColumn('old_model');
            $table->dropColumn('creation_method');
            $table->dropColumn('name');
            $table->dropColumn('cleanname');
            $table->dropColumn('url_slug');
            $table->dropColumn('spotlight');
            $table->dropColumn('allotment');
            $table->dropColumn('no_date_known');
            $table->dropColumn('price');
            $table->dropColumn('event_date');
            $table->dropColumn('deadline');
            $table->dropColumn('intro');
            $table->dropColumn('description');
            $table->dropColumn('including');
            $table->dropColumn('excluding');
            $table->dropColumn('pasta');
            $table->dropColumn('expo');
            $table->dropColumn('course');
            $table->dropColumn('warming_up');
            $table->dropColumn('weather');
            $table->dropColumn('time_limit');
            $table->dropColumn('event_memory');
            $table->dropColumn('geo_start');
            $table->dropColumn('geo_finish');
            $table->dropColumn('geo_expo');
        });
    }
}
