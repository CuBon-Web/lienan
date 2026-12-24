<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhyChooseSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('why_chooses')->truncate();
        DB::table('why_chooses')->insert([
            [
                'title' => $this->jsonText('Hàng đúng xuất xứ', 'Genuine origin'),
                'description' => $this->jsonText(
                    'Cam kết cung cấp hàng hóa đúng chất lượng, nguồn gốc và xuất xứ.',
                    'We commit to goods of the right quality, origin and source.'
                ),
                'image' => '/frontend/images/why/dung-ma.jpg',
                'link' => '',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Phân phối ủy quyền', 'Authorized distribution'),
                'description' => $this->jsonText(
                    'Phân phối ủy quyền máy khoan Hyundai Everdigm, Epiroc và lốp Techking.',
                    'Authorized distributor of Hyundai Everdigm, Epiroc drilling rigs and Techking tires.'
                ),
                'image' => '/frontend/images/why/chung-tu.jpg',
                'link' => '',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Kho sẵn tại Hà Nội', 'Stock available in Hanoi'),
                'description' => $this->jsonText(
                    'Phụ tùng, cần mũi khoan và lốp chuyên dụng luôn sẵn sàng giao hàng.',
                    'Spare parts, drill rods, bits and specialty tires are ready for delivery.'
                ),
                'image' => '/frontend/images/why/kho.jpg',
                'link' => '',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Kỹ thuật bảo trì', 'Maintenance engineering'),
                'description' => $this->jsonText(
                    'Đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì máy nén khí Atlas Copco.',
                    'Our technical team supports Atlas Copco compressor maintenance and servicing.'
                ),
                'image' => '/frontend/images/banner/bao-tri.jpg',
                'link' => '',
                'sort' => 4,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Giải pháp theo ngành', 'Industry solutions'),
                'description' => $this->jsonText(
                    'Tư vấn thiết bị, phụ tùng phù hợp mỏ, xi măng, cảng và công nghiệp.',
                    'Advice on equipment and parts for mining, cement, ports and industry.'
                ),
                'image' => '/frontend/images/why/nganh-nang.jpg',
                'link' => '',
                'sort' => 5,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Dịch vụ sau bán hàng', 'After-sales service'),
                'description' => $this->jsonText(
                    'Đồng hành cùng khách hàng với chính sách linh hoạt và hỗ trợ kỹ thuật lâu dài.',
                    'We stay with customers through flexible policies and long-term technical support.'
                ),
                'image' => '/frontend/images/Huy hiệu bảo hành theo hãng.jpg',
                'link' => '',
                'sort' => 6,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    private function jsonText($vi, $en)
    {
        return json_encode([
            ['lang_code' => 'vi', 'content' => $vi],
            ['lang_code' => 'en-US', 'content' => $en],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
