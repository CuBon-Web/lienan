<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewCusSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $json = JSON_UNESCAPED_UNICODE;

        $reviews = [
            [
                'name' => 'Nguyễn Minh Tuấn',
                'position' => 'Kỹ sư mỏ đá',
                'content' => 'LIEN AN JSC cung cấp phụ tùng máy khoan đúng mã, giao nhanh. Hàng rõ xuất xứ, hỗ trợ kỹ thuật kịp thời.',
                'avatar' => 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Trần Thu Trang',
                'position' => 'Quản đốc nhà máy xi măng',
                'content' => 'Phụ tùng máy nén khí Atlas Copco sẵn kho, đội kỹ thuật hỗ trợ bảo trì tại nhà máy rất chuyên nghiệp.',
                'avatar' => 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Lê Quốc Huy',
                'position' => 'Phụ trách thiết bị cảng',
                'content' => 'Lốp Techking giao đúng chủng loại, tư vấn cỡ lốp phù hợp xe nâng container và xe cẩu.',
                'avatar' => 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Phạm Hoàng Nam',
                'position' => 'Trưởng phòng vật tư mỏ than',
                'content' => 'Cần mũi khoan Epiroc và phụ tùng Sandvik đúng hàng, chứng từ rõ ràng, đồng hành lâu dài.',
                'avatar' => 'https://images.pexels.com/photos/614810/pexels-photo-614810.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Đỗ Thị Mai',
                'position' => 'Kỹ thuật máy xây dựng',
                'content' => 'Phụ tùng Volvo chính hãng và OEM đáp ứng tiến độ sửa chữa máy xúc, máy xúc lật.',
                'avatar' => 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Hoàng Văn Đức',
                'position' => 'Chủ đầu tư khai thác đá',
                'content' => 'Máy khoan Hyundai Everdigm được tư vấn đúng model, phụ kiện khoan đồng bộ, vận hành ổn định.',
                'avatar' => 'https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
        ];

        DB::table('reviewcus')->truncate();

        foreach ($reviews as $review) {
            DB::table('reviewcus')->insert([
                'name' => json_encode([['lang_code' => 'vi', 'content' => $review['name']]], $json),
                'position' => json_encode([['lang_code' => 'vi', 'content' => $review['position']]], $json),
                'content' => json_encode([['lang_code' => 'vi', 'content' => $review['content']]], $json),
                'status' => 1,
                'avatar' => $review['avatar'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
