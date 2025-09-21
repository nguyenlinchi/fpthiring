<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'FPT đạt Giải thưởng Công nghệ 2025',
                'content' => 'FPT được vinh danh tại lễ trao giải công nghệ toàn cầu.',
                'image_url' => '/images/news1.jpg',
                'tag' => 'News',
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'title' => 'FPT Telecom khai trương chi nhánh mới tại Hà Nội',
                'content' => 'Chi nhánh mới được kỳ vọng mang lại dịch vụ tốt hơn cho khách hàng.',
                'image_url' => '/images/news2.jpg',
                'tag' => 'News',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'title' => 'FPT Software ký hợp đồng lớn tại Nhật Bản',
                'content' => 'Hợp đồng trị giá hàng triệu USD sẽ mở rộng thị trường quốc tế.',
                'image_url' => '/images/news3.jpg',
                'tag' => 'News',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'title' => 'Chương trình đào tạo nhân sự trẻ của FPT',
                'content' => 'Hàng trăm sinh viên được đào tạo miễn phí trong chương trình mới.',
                'image_url' => '/images/news4.jpg',
                'tag' => 'News',
                'created_at' => Carbon::now()->subDays(4),
                'updated_at' => Carbon::now()->subDays(4),
            ],
            [
                'title' => 'FPT kỷ niệm 35 năm thành lập',
                'content' => 'Buổi lễ kỷ niệm diễn ra với sự tham gia của hàng ngàn nhân viên.',
                'image_url' => '/images/news5.jpg',
                'tag' => 'News',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            [
                'title' => 'Sự kiện tuyển dụng lớn tại TP.HCM',
                'content' => 'FPT Telecom tuyển dụng hàng trăm vị trí tại TP.HCM.',
                'image_url' => '/images/event1.jpg',
                'tag' => 'Event',
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'title' => 'Ngày hội công nghệ FPT TechDay 2025',
                'content' => 'Sự kiện quy tụ nhiều chuyên gia công nghệ trong và ngoài nước.',
                'image_url' => '/images/event2.jpg',
                'tag' => 'Event',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'title' => 'Workshop Kỹ năng mềm cho sinh viên',
                'content' => 'FPT tổ chức workshop nhằm nâng cao kỹ năng mềm cho thế hệ trẻ.',
                'image_url' => '/images/event3.jpg',
                'tag' => 'Event',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'title' => 'FPT chạy bộ gây quỹ vì cộng đồng',
                'content' => 'Hàng ngàn nhân viên tham gia chạy bộ gây quỹ từ thiện.',
                'image_url' => '/images/event4.jpg',
                'tag' => 'Event',
                'created_at' => Carbon::now()->subDays(4),
                'updated_at' => Carbon::now()->subDays(4),
            ],
            [
                'title' => 'Hackathon 2025 cho sinh viên IT',
                'content' => 'Cuộc thi hackathon thu hút hàng trăm sinh viên công nghệ.',
                'image_url' => '/images/event5.jpg',
                'tag' => 'Event',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
        ];

        DB::table('news')->insert($data);
    }
}
