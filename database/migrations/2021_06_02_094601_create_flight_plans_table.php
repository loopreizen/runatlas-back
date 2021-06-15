<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFlightPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flight_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_code')->unique();
            $table->string('bas_supplier')->nullable();
            $table->string('flight_type')->nullable();
            
            $table->boolean('concept')->default(0);
            $table->boolean('transfer_included')->default(0);
            $table->boolean('transfer_optional')->default(0);
            
            $table->string('start_port')->nullable();
            $table->dateTime('departure')->nullable();
            $table->integer('total')->nullable();
            $table->integer('booked')->nullable()->default(0);
            $table->text('extras')->nullable();

            $table->softDeletesTz();
            $table->timestamps();
        });

        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_plan_id');

            $table->string('bas_supplier')->nullable();
            $table->string('number')->nullable();
            $table->string('carrier')->nullable();
            $table->string('base_port')->nullable();
            $table->string('foreign_port')->nullable();
            $table->string('class')->nullable();

            $table->dateTime('departure')->nullable();
            $table->dateTime('arrival')->nullable();

            $table->softDeletesTz();
            $table->timestamps();

            $table->foreign('flight_plan_id')->references('id')->on('flight_plans')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();      
        Schema::dropIfExists('flight_plans');
        Schema::dropIfExists('flights');
        Schema::enableForeignKeyConstraints();
    }
}
