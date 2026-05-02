<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('isbns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('book_id')->foreign('book_id')->references('id')->on('books')->onDelete('cascade');
            $table->string('no_isbn');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('isbns');
    }
};
