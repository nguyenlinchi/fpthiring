<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id('id'); // IdHoSo

            // Foreign keys
            $table->unsignedBigInteger('user_id'); // IdNguoiDung
            $table->unsignedBigInteger('post_id'); // IdBaiDang

            // Applicant info
            $table->string('first_name'); // ho
            $table->string('last_name');  // ten
            $table->date('birth_date')->nullable(); // ngaySinh
            $table->string('phone')->nullable();    // soDienThoai
            $table->string('address')->nullable();  // diaChi
            $table->string('position')->nullable(); // viTri

            // Status & notes
            $table->string('status')->default('pending'); // trangThai
            $table->text('note')->nullable();             // ghiChu

            $table->timestamps();

            // Khóa ngoại
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
