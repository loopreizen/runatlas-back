<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('media', function (Blueprint $table) {
            $table->string("id")->length(10);
            $table->primary("id");

            $table->string('name')->nullable();
            $table->string('cleanname')->nullable();
            $table->enum('type', ['image', 'document'])->default('image');
            $table->string('model')->nullable();
            $table->string('preset')->nullable();

            $table->string('path')->nullable();
            $table->string('old_path')->nullable();

            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('size')->nullable();
            $table->string('alt_text')->nullable();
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
        Schema::dropIfExists('media');
    }
}
