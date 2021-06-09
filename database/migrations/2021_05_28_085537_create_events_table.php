<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->uuid('webprofile_uuid');
            $table->uuid('destination_uuid');
            $table->string('name');
            $table->string('cleanname');
            $table->string('url_slug');
            $table->string('bas_supplier_code')->nullable();

            $table->boolean('concept')->default(false);
            $table->boolean('offline')->default(false);
            $table->boolean('sold_out')->default(false);
            $table->boolean('cancelled')->default(false);
            $table->boolean('on_request')->default(false);
            $table->boolean('spotlight')->default(false);
            $table->boolean('pre_sign_up')->default(false);
            $table->boolean('airtrade_api_active')->default(false);
            $table->boolean('shirt_excluded')->default(false);

            $table->date('due_date')->nullable();
            $table->time('start_time')->nullable();

            $table->longText('description')->nullable();
            $table->text('pasta')->nullable();
            $table->text('expo')->nullable();
            $table->text('course')->nullable();
            $table->text('warming_up')->nullable();
            $table->text('weather')->nullable();
            $table->text('event_memory')->nullable();

            $table->longText('geo_start')->nullable();
            $table->longText('geo_finish')->nullable();
            $table->longText('geo_expo')->nullable();

            $table->json('slides')->nullable();
            $table->string('image_header')->nullable();
            $table->string('image_square')->nullable();
            $table->string('image_spotlight')->nullable();
            $table->string('image_coursemap')->nullable();
            $table->string('image_elevationmap')->nullable();

            $table->softDeletesTz();
            $table->timestamps();
        });

        Schema::table('arrangements', function (Blueprint $table){
            $table->integer('event_id')->after('destination_uuid')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('events');
        Schema::table('arrangements', function (Blueprint $table) {
            $table->dropColumn('event_id');
        });
    }
}
