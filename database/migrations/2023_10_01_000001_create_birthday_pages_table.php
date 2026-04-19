<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBirthdayPagesTable extends Migration
{
    public function up()
    {
        Schema::create('birthday_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('url_slug')->unique();
            $table->text('page_content');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('birthday_pages');
    }
}