<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
            public function up()
        {
            Schema::create('news', function (Blueprint $table) {
                $table->id();
                $table->string('title');              // tiêu đề bài viết
                $table->text('content');              // nội dung
                $table->string('image_url')->nullable(); // ảnh đại diện
                $table->string('tag')->default('News');  // tag (News / Event)
                $table->timestamps();                 // created_at, updated_at
            });
        }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('news');
    }
};
