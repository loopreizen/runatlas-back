<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->uuid('webprofile_uuid');
            $table->uuid('arrangement_uuid');
            $table->string('ref_page')->nullable();
            $table->string('ref_code')->length(30)->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->integer('travelers')->length(2);
            $table->integer('runners')->length(2);
            $table->json('bibs')->nullable();
            $table->date('departure_date')->nullable();
            $table->date('homecoming_date')->nullable();
            $table->string('travel_type')->nullable();
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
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
        Schema::dropIfExists('proposals');
    }
}
