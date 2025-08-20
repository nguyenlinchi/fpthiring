<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // IdBaiDang
            $table->unsignedBigInteger('employer_id'); // IdNhaTuyenDung (FK)
            $table->string('title'); // tiêu đề
            $table->decimal('salary', 15, 2)->nullable(); // lương
            $table->string('location'); // địa điểm
            $table->text('description'); // mô tả
            $table->string('experience_required')->nullable(); // yêu cầu kinh nghiệm
            $table->text('benefits')->nullable(); // quyền lợi
            $table->string('industry')->nullable(); // ngành nghề
            $table->integer('quantity')->default(1); // số lượng
            $table->string('position'); // vị trí
            $table->date('posted_at')->default(now()); // ngày đăng
            $table->date('deadline'); // ngày hạn chót
            $table->enum('status', ['open', 'closed'])->default('open'); // trạng thái
            $table->timestamps();

            $table->foreign('employer_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('posts');
    }
};
