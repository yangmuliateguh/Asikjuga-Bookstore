<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBookIdentityPivotTable extends Migration
{
    public function up()
    {
        Schema::create('book_identity', function (Blueprint $table) {
            $table->unsignedBigInteger('book_id')->index()->foreign('book_id')->references('id')->on('books')->onDelete('cascade');
            $table->unsignedBigInteger('identity_id')->index()->foreign('identity_id')->references('id')->on('identities')->onDelete('cascade');
            // $table->primary(['book_id', 'identity_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('book_identity');
    }
}
