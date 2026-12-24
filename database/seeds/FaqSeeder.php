<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('faqs')->truncate();
        DB::table('faqs')->insert([
            [
                'question' => 'LIEN AN JSC cung cấp những sản phẩm nào?',
                'answer' => '<p>LIEN AN JSC cung cấp máy khoan thủy lực, phụ tùng máy khoan Epiroc – Sandvik – Junjin, máy nén khí Atlas Copco và Sullair, phụ tùng Volvo và lốp chuyên dụng Techking.</p>',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Làm sao để nhận báo giá?',
                'answer' => '<p>Gửi model máy, mã phụ tùng hoặc nhu cầu thiết bị qua form liên hệ, Zalo 0903 246 456 hoặc email Nhubien@lienan.com.vn. LIEN AN JSC tư vấn và báo giá theo từng hạng mục.</p>',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Hàng có sẵn tại kho Hà Nội không?',
                'answer' => '<p>Nhiều dòng phụ tùng máy khoan, máy nén khí và lốp chuyên dụng luôn có sẵn tại kho Hà Nội để giao nhanh cho khách hàng.</p>',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'LIEN AN JSC phân phối những thương hiệu nào?',
                'answer' => '<p>Chúng tôi phân phối ủy quyền Hyundai Everdigm, Epiroc, Techking và cung cấp phụ tùng Sandvik, Junjin (Soosan), Atlas Copco, Ingersoll-Rand, Volvo, Sullair, Big Stone Korea.</p>',
                'sort' => 4,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Có hỗ trợ bảo trì máy nén khí không?',
                'answer' => '<p>Có. Bên cạnh phụ tùng chính hãng Atlas Copco, LIEN AN JSC có đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì và đại tu máy nén khí.</p>',
                'sort' => 5,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Cam kết chất lượng như thế nào?',
                'answer' => '<p>LIEN AN JSC cam kết cung cấp hàng hóa đúng chất lượng, xuất xứ, với phương châm UY TÍN – CHẤT LƯỢNG – HIỆU QUẢ và dịch vụ sau bán hàng.</p>',
                'sort' => 6,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
