<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->ulid('id')->index();
            $table->string('title');
            $table->string('body')->nullable();
            $table->boolean('published')->default(false)->index();
            $table->dateTime('published_at')->nullable()->index();

            $table->foreignUlid('main_image_id')->nullable()->references('id')->on('images')->onUpdate('cascade')->onDelete('set null');
            $table->index('main_image_id');

            $table->foreignUlid('metadata_id')->references('id')->on('metadata')->onUpdate('cascade')->onDelete('cascade');
            $table->index('metadata_id');

            $table->ulidMorphs('author');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
}
