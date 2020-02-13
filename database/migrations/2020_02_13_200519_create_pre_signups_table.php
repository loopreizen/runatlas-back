<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreSignupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_signups', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->string('ref_code')->length(30);
            $table->uuid('arrangement_uuid');
            $table->uuid('webprofile_uuid');
            $table->integer('travelers')->nullable();
            $table->integer('runners')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->length(30)->nullable();
            $table->string('case_num')->length(10)->unique()->nullable();
            $table->boolean('paid')->nullable();
            $table->boolean('done')->nullable();
            $table->text('comments')->nullable();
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
        Schema::dropIfExists('pre_signups');
    }
}
