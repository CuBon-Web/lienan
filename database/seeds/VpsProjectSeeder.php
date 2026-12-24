<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VpsProjectSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $images = [
            '/frontend/images/du-an/lop-mo.jpg',
            '/frontend/images/du-an/lop-kho.jpg',
            '/frontend/images/du-an/junjin.jpg',
            '/frontend/images/why/dai-tu.jpg',
            '/frontend/images/du-an/lop-cang.jpg',
            '/frontend/images/du-an/lop-cau.jpg',
            '/frontend/images/du-an/epiroc.jpg',
            '/frontend/images/du-an/volvo.jpg',
            '/frontend/images/slider/slider-1.jpg',
            '/frontend/images/slider/slider-2.jpg',
            '/frontend/images/about/about.jpg',
            '/frontend/images/banner2.jpg',
            '/frontend/images/why/kho.jpg',
            '/frontend/images/banner/phu-tung.jpg',
            '/frontend/images/banner/bao-tri.jpg',
            '/frontend/images/du-an/koken.jpg',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('projects')->truncate();
        DB::table('project_categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $catalog = [
            [
                'name' => 'Khai thác mỏ',
                'description' => 'Máy khoan, phụ tùng và lốp chuyên dụng cho mỏ than, mỏ đá.',
                'projects' => [
                    [
                        'name' => 'Bàn giao lốp Techking cho dự án Hạ Long Xanh',
                        'location' => 'Hạ Long, Quảng Ninh',
                        'scale' => '02 container, 210 bộ lốp',
                        'operate' => '2026',
                        'desc' => 'LIEN AN JSC bàn giao 210 bộ lốp xe tải mỏ Techking ETRT9 14.00R25 cho dự án Hạ Long Xanh.',
                        'content' => '<p>LIEN AN JSC bàn giao 02 container tương đương 210 bộ lốp xe tải mỏ Techking ETRT9 14.00R25 cho dự án Hạ Long Xanh.</p>',
                    ],
                    [
                        'name' => 'Giao lốp xe tải mỏ Techking về Quảng Ninh',
                        'location' => 'Hạ Long, Quảng Ninh',
                        'scale' => 'Lốp xe tải mỏ Techking ETRT9 14.00R25',
                        'operate' => '2026',
                        'desc' => 'Giao lốp xe tải mỏ Techking ETRT9 14.00R25 về dự án tại Hạ Long, Quảng Ninh.',
                        'content' => '<p>LIEN AN JSC giao lốp xe tải Techking ETRT9 14.00R25 về dự án Hạ Long – Quảng Ninh, đáp ứng tiến độ thay lốp cho thiết bị vận tải mỏ.</p>',
                    ],
                ],
            ],
            [
                'name' => 'Nhà máy xi măng',
                'description' => 'Phụ tùng máy khoan, máy nén khí và vật tư cho nhà máy xi măng.',
                'projects' => [
                    [
                        'name' => 'Cung cấp vật tư máy khoan Junjin cho nhà máy xi măng',
                        'location' => 'Nhà máy xi măng',
                        'scale' => 'Vật tư máy khoan Junjin (Soosan)',
                        'operate' => '2026',
                        'desc' => 'Giao vật tư máy khoan Junjin (Soosan) cho nhà máy xi măng.',
                        'content' => '<p>LIEN AN JSC giao hàng vật tư máy khoan thủy lực Junjin (Soosan) cho nhà máy xi măng. Phụ tùng được nhập khẩu trực tiếp và đối chiếu theo model máy đang vận hành.</p>',
                    ],
                    [
                        'name' => 'Bàn giao cụm nén khí Atlas Copco tại Hà Nam',
                        'location' => 'Hà Nam',
                        'scale' => 'Cụm nén khí Atlas Copco 1616 7409 80',
                        'operate' => '2025',
                        'desc' => 'Bàn giao cụm nén khí chính hãng Atlas Copco cho nhà máy xi măng ở Hà Nam.',
                        'content' => '<p>LIEN AN JSC bàn giao cụm nén khí chính hãng Atlas Copco mã 1616 7409 80 cho nhà máy xi măng tại Hà Nam.</p>',
                    ],
                ],
            ],
            [
                'name' => 'Cảng biển',
                'description' => 'Lốp xe nâng container, lốp xe cẩu và thiết bị xếp dỡ.',
                'projects' => [
                    [
                        'name' => 'Lốp xe nâng container Techking cho cảng biển',
                        'location' => 'Cảng biển miền Nam',
                        'scale' => 'Lốp Techking TKPORTH II 18.00-25',
                        'operate' => '2025',
                        'desc' => 'Bàn giao lốp xe nâng container Techking TKPORTH II 18.00-25 cho khách hàng cảng biển.',
                        'content' => '<p>LIEN AN JSC bàn giao lốp xe nâng container Techking TKPORTH II 18.00-25, phục vụ thiết bị xếp dỡ tại cảng.</p>',
                    ],
                    [
                        'name' => 'Lốp xe cẩu Techking tại cảng biển miền Trung',
                        'location' => 'Cảng biển miền Trung',
                        'scale' => 'Lốp Techking 14.00-24 GK899C',
                        'operate' => '2025',
                        'desc' => 'Giao lốp Techking 14.00-24 GK899C lắp cho cẩu bờ cảng biển miền Trung.',
                        'content' => '<p>LIEN AN JSC giao lốp Techking 14.00-24 GK899C 32PR TT lắp cho cẩu bờ tại cảng biển miền Trung.</p>',
                    ],
                ],
            ],
            [
                'name' => 'Công nghiệp và xây dựng',
                'description' => 'Máy nén khí, phụ tùng Volvo và giải pháp khí nén công nghiệp.',
                'projects' => [
                    [
                        'name' => 'Cần khoan và mũi khoan Epiroc tại Hà Nội',
                        'location' => 'Hà Nội',
                        'scale' => 'Cần khoan và mũi khoan Epiroc',
                        'operate' => '2025',
                        'desc' => 'Cần khoan và mũi khoan thương hiệu Epiroc đã có mặt tại kho Hà Nội.',
                        'content' => '<p>LIEN AN JSC đưa cần khoan và mũi khoan Epiroc về Hà Nội, sẵn sàng cung cấp cho khách hàng mỏ và nhà máy.</p>',
                    ],
                    [
                        'name' => 'Lốp xúc lật Techking về kho Hà Nội',
                        'location' => 'Kho Hà Nội',
                        'scale' => 'Lốp xúc lật Techking MATE E3L3 26.5R25',
                        'operate' => '2025',
                        'desc' => 'Lô hàng lốp xúc lật Techking MATE E3L3 26.5R25 đã về kho Hà Nội.',
                        'content' => '<p>Lốp xúc lật Techking MATE E3L3 26.5R25 đã về kho Hà Nội và sẵn sàng giao cho khách hàng.</p>',
                    ],
                ],
            ],
        ];

        $cateIds = [];
        foreach ($catalog as $i => $cate) {
            $cateId = DB::table('project_categories')->insertGetId([
                'name' => $cate['name'],
                'slug' => to_slug($cate['name']),
                'description' => $cate['description'],
                'content' => '',
                'image' => json_encode([$images[$i % count($images)]]),
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $cateIds[$cate['name']] = $cateId;
        }

        $offset = 0;
        foreach ($catalog as $cate) {
            foreach ($cate['projects'] as $project) {
                $gallery = [
                    $images[$offset % count($images)],
                    $images[($offset + 1) % count($images)],
                    $images[($offset + 2) % count($images)],
                ];
                $offset += 2;

                DB::table('projects')->insert([
                    'project_cate_id' => $cateIds[$cate['name']],
                    'name' => $project['name'],
                    'cate_id' => null,
                    'slug' => to_slug($project['name']),
                    'description' => json_encode([
                        ['lang_code' => 'vi', 'content' => $project['desc']],
                    ], JSON_UNESCAPED_UNICODE),
                    'content' => json_encode([
                        ['lang_code' => 'vi', 'content' => $project['content']],
                    ], JSON_UNESCAPED_UNICODE),
                    'location' => $project['location'],
                    'scale' => $project['scale'],
                    'operate' => $project['operate'],
                    'images' => json_encode($gallery),
                    'status' => 1,
                    'show_home' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
