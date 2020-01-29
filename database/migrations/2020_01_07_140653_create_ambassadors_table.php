<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmbassadorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ambassadors', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('url_slug')->nullable();
            $table->text('short_bio')->nullable();
            $table->longText('bio')->nullable();
            $table->longText('page_content')->nullable();
            $table->json('images')->nullable();
            $table->integer('position')->length(3)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ambassadors');
    }
}
