<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProcessStepSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('process_steps')->truncate();
        DB::table('process_steps')->insert([
            [
                'title' => 'Tiếp nhận nhu cầu',
                'description' => 'Tiếp nhận model máy, mã phụ tùng hoặc yêu cầu thiết bị từ khách hàng.',
                'image' => '/frontend/images/quytrinh/gui-ma.svg',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Tư vấn và báo giá',
                'description' => 'Tư vấn hàng chính hãng hoặc OEM phù hợp, báo giá rõ ràng theo từng hạng mục.',
                'image' => '/frontend/images/quytrinh/bao-gia.svg',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Xuất kho và giao hàng',
                'description' => 'Chuẩn bị hàng tại kho Hà Nội, giao toàn quốc cho mỏ, nhà máy và công trình.',
                'image' => '/frontend/images/quytrinh/giao-hang.svg',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Hỗ trợ sau bán hàng',
                'description' => 'Hướng dẫn sử dụng, bảo trì và hỗ trợ kỹ thuật sau khi bàn giao.',
                'image' => '/frontend/images/quytrinh/ban-giao.svg',
                'sort' => 4,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
