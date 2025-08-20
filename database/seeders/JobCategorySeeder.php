<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobCategory;

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Phục vụ', 'Phụ bếp', 'Rửa bát', 'Dọn dẹp'];

        foreach ($categories as $category) {
            JobCategory::create(['name' => $category]);
        }
    }
}
