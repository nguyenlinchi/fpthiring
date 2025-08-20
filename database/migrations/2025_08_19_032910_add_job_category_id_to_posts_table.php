<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // thêm cột job_category_id
            $table->unsignedBigInteger('job_category_id')->nullable()->after('id');

            // tạo khóa ngoại
            $table->foreign('job_category_id')
                  ->references('id')
                  ->on('job_categories')
                  ->onDelete('cascade'); 
        });
    }

   public function down(): void
{
    Schema::table('posts', function (Blueprint $table) {
        if (Schema::hasColumn('posts', 'job_category_id')) {
            // Chỉ drop foreign key nếu nó tồn tại
            try {
                $table->dropForeign(['job_category_id']);
            } catch (\Exception $e) {
                // bỏ qua lỗi nếu chưa có foreign key
            }
            $table->dropColumn('job_category_id');
        }
    });
}

};
