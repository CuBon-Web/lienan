<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\models\product\Category;
use App\models\product\TypeProduct;
use App\models\product\Product;

class VpsProductSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $img = '/uploads/lienan/products/';

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('variant_sku_value')->truncate();
        DB::table('products')->truncate();
        DB::table('product_type_two')->truncate();
        DB::table('product_type')->truncate();
        DB::table('product_category')->truncate();
        if (DB::getSchemaBuilder()->hasTable('tags')) {
            DB::table('tags')->truncate();
        }
        if (DB::getSchemaBuilder()->hasTable('tag_cate')) {
            DB::table('tag_cate')->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $catalog = [
            [
                'name' => 'Máy khoan thuỷ lực Hyundai Everdigm',
                'content' => 'Nhà phân phối ủy quyền chính thức các dòng máy khoan Hyundai Everdigm tại Việt Nam: máy khoan đập đỉnh, đập đáy, thăm dò địa chất và phụ kiện khoan.',
                'avatar' => $img . 'everdigm-b.jpeg',
                'types' => [
                    'Máy khoan đập đỉnh',
                    'Máy khoan đập đáy',
                    'Máy khoan thăm dò địa chất',
                    'Phụ kiện khoan',
                ],
                'products' => [
                    [
                        'name' => 'Máy khoan đập đỉnh HYUNDAI EVERDIGM -Model T400',
                        'type' => 'Máy khoan đập đỉnh',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . 'everdigm-b.jpeg', $img . 'everdigm-c.jpeg'],
                        'desc' => 'Máy khoan thuỷ lực đập đỉnh hiệu Hyundai Everdigm model T400 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ Hàn Quốc, đường kính lỗ khoan 64-102 mm, động cơ Diesel Cummins bền bỉ, linh hoạt và chi phí vận hành, bảo dưỡng thấp. Phù hợp công trình xây dựng, khoan đá.',
                        'content' => $this->contentWithSpecs(
                            'Máy khoan thuỷ lực đập đỉnh hiệu Hyundai Everdigm model T400 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ: Hàn Quốc, có đường kính lỗ khoan 64-102 mm, động cơ Diesel-Cummins bền bỉ, linh hoạt và đặc biệt chi phí vận hành, bảo dưỡng thấp. Phù hợp các ngành nghề: công trình xây dựng, khoan đá.',
                            [
                                ['Model', 'T 400'],
                                ['Đường kính lỗ khoan', '64-102 mm'],
                                ['Búa khoan', 'EHD 185'],
                                ['Máy nén khí', '5,4 m3/phút'],
                                ['Động cơ', 'Cummins QSB6.7-173 HP'],
                                ['Trọng lượng', '12.300 kg'],
                            ],
                            [$img . 'everdigm-b.jpeg']
                        ),
                        'specs' => [
                            ['title' => 'Model', 'detail' => 'T 400'],
                            ['title' => 'Đường kính lỗ khoan', 'detail' => '64-102 mm'],
                            ['title' => 'Búa khoan', 'detail' => 'EHD 185'],
                            ['title' => 'Máy nén khí', 'detail' => '5,4 m3/phút'],
                            ['title' => 'Động cơ', 'detail' => 'Cummins QSB6.7-173 HP'],
                            ['title' => 'Trọng lượng', 'detail' => '12.300 kg'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                        ],
                    ],
                    [
                        'name' => 'Máy khoan đập đáy HYUNDAI EVERDIGM-Model D700',
                        'type' => 'Máy khoan đập đáy',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . 'may-khoan-1.jpg', $img . 'mk.jpg'],
                        'desc' => 'Máy khoan thủy lực đập đáy Hyundai Everdigm D700, sản xuất tại Hàn Quốc, trang bị động cơ CAT, đường kính lỗ khoan lên đến 178 mm. Ứng dụng cho các mỏ, khai trường rộng lớn.',
                        'content' => $this->contentWithSpecs(
                            'Máy khoan thủy lực đập đáy Hyundai Everdigm, được sản xuất tại Hàn Quốc, trang bị động cơ CAT (Mỹ) bền bỉ, đường kính lỗ khoan lên đến 178 mm. Búa khoan đập đáy do tập đoàn Hyundai Everdigm sản xuất. Ứng dụng cho các mỏ, khai trường rộng lớn, quy mô khai thác nhiều.',
                            [
                                ['Model', 'D 700'],
                                ['Đường kính lỗ khoan', '115-178 mm'],
                                ['Búa khoan', 'ERD 65'],
                                ['Máy nén khí', '25 m3/phút - 25 bar'],
                                ['Động cơ', 'CAT C13'],
                                ['Trọng lượng', '24.800 kg'],
                            ],
                            [$img . 'may-khoan-1.jpg']
                        ),
                        'specs' => [
                            ['title' => 'Model', 'detail' => 'D 700'],
                            ['title' => 'Đường kính lỗ khoan', 'detail' => '115-178 mm'],
                            ['title' => 'Búa khoan', 'detail' => 'ERD 65'],
                            ['title' => 'Máy nén khí', 'detail' => '25 m3/phút - 25 bar'],
                            ['title' => 'Động cơ', 'detail' => 'CAT C13'],
                            ['title' => 'Trọng lượng', 'detail' => '24.800 kg'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                        ],
                    ],
                    [
                        'name' => 'Máy khoan đập đỉnh HYUNDAI EVERDIGM-Model T 500',
                        'type' => 'Máy khoan đập đỉnh',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . 'everdigm-c.jpeg', $img . 'everdigm-a.jpeg'],
                        'desc' => 'Máy khoan thủy lực đập đỉnh Hyundai Everdigm T500, xuất xứ Hàn Quốc, đường kính lỗ khoan 64-127 mm, phù hợp khai thác mỏ, công trình xây dựng và khoan đá.',
                        'content' => $this->contentWithSpecs(
                            'Máy khoan thủy lực đập đỉnh hiệu Hyundai Everdigm model T500 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ: Hàn Quốc, có đường kính lỗ khoan 64-127 mm, động cơ Diesel-Cummins bền bỉ, linh hoạt và chi phí vận hành, bảo dưỡng thấp. Phù hợp khai thác mỏ, công trình xây dựng, khoan đá.',
                            [
                                ['Model', 'T 500'],
                                ['Đường kính lỗ khoan', '64-122 mm'],
                                ['Búa khoan', 'EHD 230'],
                                ['Máy nén khí', '11 m3/phút'],
                                ['Động cơ', 'Cummins 6CTAA8.2C-260HP'],
                                ['Trọng lượng', '14.850 kg'],
                            ],
                            [$img . 'everdigm-c.jpeg']
                        ),
                        'specs' => [
                            ['title' => 'Model', 'detail' => 'T 500'],
                            ['title' => 'Đường kính lỗ khoan', 'detail' => '64-122 mm'],
                            ['title' => 'Búa khoan', 'detail' => 'EHD 230'],
                            ['title' => 'Máy nén khí', 'detail' => '11 m3/phút'],
                            ['title' => 'Động cơ', 'detail' => 'Cummins 6CTAA8.2C-260HP'],
                            ['title' => 'Trọng lượng', 'detail' => '14.850 kg'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                        ],
                    ],
                    [
                        'name' => 'Máy khoan đập đỉnh HYUNDAI EVERDIGM MODE T450',
                        'type' => 'Máy khoan đập đỉnh',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . 'everdigm-a.jpeg', $img . 'everdigm-b.jpeg'],
                        'desc' => 'Máy khoan thủy lực đập đỉnh Hyundai Everdigm T450, xuất xứ Hàn Quốc, đường kính lỗ khoan 64-112 mm, động cơ Cummins hoặc CAT, phù hợp khai thác mỏ và công trình xây dựng.',
                        'content' => $this->contentWithSpecs(
                            'Máy khoan thủy lực đập đỉnh hiệu Hyundai Everdigm model T450 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ: Hàn Quốc, có đường kính lỗ khoan 64-112 mm, động cơ Diesel-Cummins / CAT bền bỉ, linh hoạt và chi phí vận hành, bảo dưỡng thấp. Phù hợp khai thác mỏ, công trình xây dựng, khoan đá.',
                            [
                                ['Model', 'T 450'],
                                ['Đường kính lỗ khoan', '64-112 mm'],
                                ['Búa khoan', 'EHD 210'],
                                ['Máy nén khí', '08 m3/phút'],
                                ['Động cơ', 'Cummins QSB6.7-173 HP / CAT 7.1-225HP'],
                                ['Trọng lượng', '14.850 kg'],
                            ],
                            [$img . 'everdigm-a.jpeg']
                        ),
                        'specs' => [
                            ['title' => 'Model', 'detail' => 'T 450'],
                            ['title' => 'Đường kính lỗ khoan', 'detail' => '64-112 mm'],
                            ['title' => 'Búa khoan', 'detail' => 'EHD 210'],
                            ['title' => 'Máy nén khí', 'detail' => '08 m3/phút'],
                            ['title' => 'Động cơ', 'detail' => 'Cummins QSB6.7-173 HP / CAT 7.1-225HP'],
                            ['title' => 'Trọng lượng', 'detail' => '14.850 kg'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                        ],
                    ],
                    [
                        'name' => 'Máy khoan thăm dò địa chất HYUNDAI EVERDIGM-model ECR18',
                        'type' => 'Máy khoan thăm dò địa chất',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . 'everdigm-02.jpeg', $img . 'everdigm-2022.jpg'],
                        'desc' => 'Máy khoan thăm dò, lấy mẫu địa chất Hyundai Everdigm ECR18, sản xuất tại Hàn Quốc, độ sâu khoan hơn 2.000 mét.',
                        'content' => $this->contentWithSpecs(
                            'Máy khoan thăm dò, lấy mẫu địa chất Hyundai Everdigm, được sản xuất tại Hàn Quốc, do tập đoàn Hyundai Everdigm sản xuất, có độ khoan sâu đến hơn 2.000 mét.',
                            [
                                ['Model', 'ECR 18'],
                                ['Lực kéo', '18 tấn'],
                                ['Đầu xoay', '04 bậc, 02 bậc'],
                                ['Khoan sâu', '2.250 mét'],
                                ['Động cơ', '6CTAA8.3C-260 HP'],
                                ['Trọng lượng', '9.000 kg'],
                            ],
                            [$img . 'everdigm-02.jpeg']
                        ),
                        'specs' => [
                            ['title' => 'Model', 'detail' => 'ECR 18'],
                            ['title' => 'Lực kéo', 'detail' => '18 tấn'],
                            ['title' => 'Đầu xoay', 'detail' => '04 bậc, 02 bậc'],
                            ['title' => 'Khoan sâu', 'detail' => '2.250 mét'],
                            ['title' => 'Động cơ', 'detail' => '6CTAA8.3C-260 HP'],
                            ['title' => 'Trọng lượng', 'detail' => '9.000 kg'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                        ],
                    ],
                    [
                        'name' => 'Phụ kiện khoan',
                        'type' => 'Phụ kiện khoan',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . 'phu-kien-IMG_5333.JPG', $img . 'everdigm-2022.jpg'],
                        'desc' => 'Phụ kiện khoan: cần khoan, mũi khoan, chuôi búa được sản xuất và quản lý chất lượng theo tiêu chuẩn nhà sản xuất Hyundai Everdigm (Hàn Quốc).',
                        'content' => '<p>Phụ kiện khoan: Cần khoan-Mũi khoan-Chuôi búa được sản xuất và quản lý chất lượng theo tiêu chuẩn nhà sản xuất Hyundai Everdigm (Hàn Quốc).</p>'
                            . '<p>Cần mũi khoan: T51-T45-T38.</p>'
                            . '<p>Mũi khoan 89mm-102mm-115mm-127 mm.</p>'
                            . '<p>Mũi khoan-búa khoan đập đáy.</p>'
                            . '<p><img alt="Phụ kiện khoan Hyundai Everdigm" src="' . $img . 'phu-kien-IMG_5333.JPG" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Cần mũi khoan', 'detail' => 'T51-T45-T38'],
                            ['title' => 'Mũi khoan', 'detail' => '89mm-102mm-115mm-127 mm'],
                            ['title' => 'Loại', 'detail' => 'Mũi khoan, búa khoan đập đáy, chuôi búa'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Phụ tùng máy xây dựng VOLVO',
                'content' => 'Phụ tùng chính hãng và OEM cho máy xúc đào, máy xúc lật và xe ô tô tải ben khung mềm Volvo.',
                'avatar' => $img . '02-banner-3.jpg',
                'types' => [
                    'Phụ tùng Volvo',
                ],
                'products' => [
                    [
                        'name' => 'Phụ tùng máy xây dựng VOLVO',
                        'type' => 'Phụ tùng Volvo',
                        'origin' => 'Thụy Điển',
                        'images' => [$img . '02-banner-3.jpg', $img . '02-IMG_2502-1-.JPG', $img . 'volvo-IMG_2509.JPG'],
                        'desc' => 'Phụ tùng chính hãng hiệu Volvo, nguồn gốc xuất xứ rõ ràng. Cam kết đúng chất lượng, xuất xứ.',
                        'content' => '<p>Phụ tùng chính hãng hiệu Volvo, nguồn gốc xuất xứ rõ ràng. Cam kết đúng chất lượng, xuất xứ.</p>'
                            . '<p>Phụ tùng chính hãng hiệu Volvo cho các máy: xúc đào, xúc lật, xe ô tô tải ben (khung mềm).</p>'
                            . '<p><img alt="Phụ tùng Volvo" src="' . $img . '02-IMG_2502-1-.JPG" /></p>'
                            . '<p><img alt="Phụ tùng Volvo" src="' . $img . '02-IMG_2505.JPG" /></p>'
                            . '<p><img alt="Phụ tùng Volvo" src="' . $img . '02-IMG_2506.JPG" /></p>'
                            . '<p><img alt="Phụ tùng Volvo" src="' . $img . '02-IMG_2507.JPG" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Ứng dụng', 'detail' => 'Máy xúc đào, máy xúc lật, xe ô tô tải ben khung mềm Volvo'],
                            ['title' => 'Chất lượng', 'detail' => 'Chính hãng, nguồn gốc xuất xứ rõ ràng'],
                            ['title' => 'Xuất xứ', 'detail' => 'Thụy Điển'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Phụ tùng máy khoan thuỷ lực',
                'content' => 'Phụ tùng và phụ kiện máy khoan thủy lực Epiroc, Sandvik, Soosan CMS / Junjin.',
                'avatar' => $img . '07-may-khoan.jpg',
                'types' => [
                    'Phụ tùng Epiroc',
                    'Phụ tùng Sandvik',
                    'Phụ tùng Soosan CMS Junjin',
                ],
                'products' => [
                    [
                        'name' => 'Phụ tùng máy khoan Epiroc',
                        'type' => 'Phụ tùng Epiroc',
                        'origin' => 'Thụy Điển',
                        'images' => [$img . '07-may-khoan.jpg', $img . '07-may-khoan-xoay-cau-1.jpg', $img . '07-may-khoan-xoay-cau-2.jpg'],
                        'desc' => 'Phụ tùng chính hãng Epiroc, có nguồn gốc, xuất xứ rõ ràng.',
                        'content' => '<p>Phụ tùng chính hãng Epiroc, có nguồn gốc, xuất xứ rõ ràng.</p>'
                            . '<p>Bơm chính. Phin lọc chính hãng Epiroc. Gầm-xích di chuyển máy khoan Epiroc.</p>'
                            . '<p><img alt="Máy khoan Epiroc" src="' . $img . '07-may-khoan-xoay-cau-2.jpg" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Hãng', 'detail' => 'Epiroc (Atlas Copco)'],
                            ['title' => 'Nhóm phụ tùng', 'detail' => 'Bơm chính, phin lọc, gầm-xích di chuyển'],
                            ['title' => 'Xuất xứ', 'detail' => 'Thụy Điển'],
                        ],
                    ],
                    [
                        'name' => 'Phụ tùng máy khoan Sanvik',
                        'type' => 'Phụ tùng Sandvik',
                        'origin' => 'Thụy Điển',
                        'images' => [$img . '08-phu-tung-may-khoan-sanvik.jpg', $img . '08-may-khoan-sanvic-1.jpg'],
                        'desc' => 'Phụ tùng chính hãng Sandvik, được LIEN AN JSC nhập khẩu trực tiếp, có nguồn gốc, xuất xứ rõ ràng.',
                        'content' => '<p>Phụ tùng chính hãng Sandvik, được LIEN AN JSC nhập khẩu trực tiếp, có nguồn gốc, xuất xứ rõ ràng.</p>'
                            . '<p><img alt="Phụ tùng máy khoan Sandvik" src="' . $img . '08-may-khoan-sanvic-1.jpg" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Hãng', 'detail' => 'Sandvik'],
                            ['title' => 'Nguồn hàng', 'detail' => 'LIEN AN JSC nhập khẩu trực tiếp'],
                            ['title' => 'Xuất xứ', 'detail' => 'Thụy Điển'],
                        ],
                    ],
                    [
                        'name' => 'Phụ tùng máy khoan SOOSAN CMS (JUNJIN / Hàn Quốc)',
                        'type' => 'Phụ tùng Soosan CMS Junjin',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . '09-may-khoan-junjin.jpg'],
                        'desc' => 'Phụ tùng máy khoan thủy lực đập đỉnh SOOSAN CMS (JUNJIN), dễ vận hành và bảo dưỡng. Búa khoan hoạt động năng suất và hiệu quả.',
                        'content' => '<p>Máy khoan thủy lực đập đỉnh SOOSAN CMS (JUNJIN), dễ vận hành và bảo dưỡng. Búa khoan hoạt động năng suất và hiệu quả.</p>'
                            . '<p>MÁY KHOAN THỦY LỰC JD-1300 &amp; JD-1400.</p>'
                            . '<p>Xuất xứ: KOREA (Hàn Quốc). Búa khoan: YH135 / JET 11. Cần khoan: T45 / T51.</p>'
                            . '<p>Động cơ: CUMMINS QSC8.3 (Mỹ)</p>'
                            . '<p>Công suất động cơ: 260HP/2.200 vòng/phút (153kw)</p>'
                            . '<p>Máy nén khí: AIRMAN-JAPAN (Nhật Bản)</p>'
                            . '<p>Chiều dài cần khoan: 3660mm</p>'
                            . '<p>Đường kính lỗ khoan: 102mm - 127mm</p>'
                            . '<p>Độ sâu lỗ khoan lớn nhất: 25m</p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Model tham chiếu', 'detail' => 'JD-1300 & JD-1400'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                            ['title' => 'Búa khoan', 'detail' => 'YH135 / JET 11'],
                            ['title' => 'Cần khoan', 'detail' => 'T45 / T51'],
                            ['title' => 'Động cơ', 'detail' => 'CUMMINS QSC8.3 (Mỹ)'],
                            ['title' => 'Công suất động cơ', 'detail' => '260HP/2.200 vòng/phút (153kw)'],
                            ['title' => 'Máy nén khí', 'detail' => 'AIRMAN-JAPAN'],
                            ['title' => 'Chiều dài cần khoan', 'detail' => '3660mm'],
                            ['title' => 'Đường kính lỗ khoan', 'detail' => '102mm - 127mm'],
                            ['title' => 'Độ sâu lỗ khoan lớn nhất', 'detail' => '25m'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Máy nén khí công nghiệp SULLAIR',
                'content' => 'Máy nén khí công nghiệp Sullair, gồm máy nén khí di động và máy nén khí cố định trục vít.',
                'avatar' => $img . '14-may-nen-khi-Sullair-1.jpg',
                'types' => [
                    'Máy nén khí di động',
                    'Máy nén khí công nghiệp',
                ],
                'products' => [
                    [
                        'name' => 'Máy nén khí di động Sullair',
                        'type' => 'Máy nén khí di động',
                        'origin' => 'Mỹ',
                        'images' => [$img . '14-may-nen-khi-Sullair-1.jpg', $img . '14-may-nen-khi-Sullair-2.jpg'],
                        'desc' => 'SULLAIR là nhà sản xuất máy nén khí đến từ Mỹ, chuyên cấp khí ứng dụng cho may mặc, dược phẩm, thực phẩm đồ uống, xây dựng và khai thác mỏ.',
                        'content' => '<p>SULLAIR là nhà sản xuất máy nén khí đến từ Mỹ, chuyên cấp khí ứng dụng cho các ngành may mặc, sản xuất dược phẩm, thực phẩm đồ uống, xây dựng và khai thác mỏ, với 03 dòng máy nén khí cơ bản là loại trục vít có dầu và không dầu và máy nén khí di động.</p>'
                            . '<p>Máy nén khí trục vít di động (động cơ diesel và động cơ điện 03 pha).</p>'
                            . '<p><img alt="Máy nén khí di động Sullair" src="' . $img . '14-may-nen-khi-Sullair-1.jpg" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Hãng', 'detail' => 'Sullair'],
                            ['title' => 'Loại', 'detail' => 'Máy nén khí trục vít di động'],
                            ['title' => 'Động cơ', 'detail' => 'Diesel và điện 03 pha'],
                            ['title' => 'Xuất xứ', 'detail' => 'Mỹ'],
                        ],
                    ],
                    [
                        'name' => 'Máy nén khí công nghiệp Sullair',
                        'type' => 'Máy nén khí công nghiệp',
                        'origin' => 'Mỹ',
                        'images' => [$img . '15-may-nen-khi-Sullair-2.jpg', $img . '14-may-nen-khi-Sullair-1.jpg'],
                        'desc' => 'Máy nén khí công nghiệp Sullair, dòng cố định trục vít Series WS, LS phục vụ nhà máy và hệ thống khí nén.',
                        'content' => '<p>SULLAIR là nhà sản xuất máy nén khí đến từ Mỹ, chuyên cấp khí ứng dụng cho các ngành may mặc, sản xuất dược phẩm, thực phẩm đồ uống, xây dựng và khai thác mỏ.</p>'
                            . '<p>Máy nén khí cố định trục vít: Series WS04-75 - WS18-75 24KT - Series LS20 &amp; 20S - Series LS90-110.</p>'
                            . '<p><img alt="Máy nén khí công nghiệp Sullair" src="' . $img . '15-may-nen-khi-Sullair-2.jpg" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Hãng', 'detail' => 'Sullair'],
                            ['title' => 'Loại', 'detail' => 'Máy nén khí cố định trục vít'],
                            ['title' => 'Series', 'detail' => 'WS04-75, WS18-75 24KT, LS20 & 20S, LS90-110'],
                            ['title' => 'Xuất xứ', 'detail' => 'Mỹ'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Phụ tùng máy nén khí Atlas Copco',
                'content' => 'Phụ tùng máy nén khí di động diesel và máy nén cố định Atlas Copco.',
                'avatar' => $img . 'atlas-IMG_6125.JPG',
                'types' => [
                    'Phụ tùng máy nén di động',
                    'Phụ tùng máy nén cố định',
                ],
                'products' => [
                    [
                        'name' => 'Phụ tùng máy nén khí di động (diesel) Atlas Copco',
                        'type' => 'Phụ tùng máy nén di động',
                        'origin' => 'Thụy Điển',
                        'images' => [$img . '11-may-nen-khi-di-dong-alasco.jpg', $img . 'atlas-IMG_1265D.JPG'],
                        'desc' => 'Phụ tùng máy nén khí di động Atlas Copco, máy nén khí chạy bằng động cơ diesel hoặc động cơ điện phục vụ ngành khai thác mỏ.',
                        'content' => '<p>Máy nén khí di động Atlas Copco - máy nén khí chạy bằng động cơ diesel (hoặc động cơ điện) phục vụ cho ngành khai thác mỏ.</p>'
                            . '<p><img alt="Máy nén khí di động Atlas Copco" src="' . $img . '11-may-nen-khi-di-dong-alasco.jpg" /></p>'
                            . '<p><img alt="Bảo dưỡng máy nén khí Atlas Copco" src="' . $img . 'atlas-IMG_1265D.JPG" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Hãng', 'detail' => 'Atlas Copco'],
                            ['title' => 'Loại máy', 'detail' => 'Máy nén khí di động diesel hoặc điện'],
                            ['title' => 'Ứng dụng', 'detail' => 'Khai thác mỏ'],
                            ['title' => 'Xuất xứ', 'detail' => 'Thụy Điển'],
                        ],
                    ],
                    [
                        'name' => 'Phụ tùng máy nén cố định Atlas Copco',
                        'type' => 'Phụ tùng máy nén cố định',
                        'origin' => 'EU',
                        'images' => [$img . 'atlas-IMG_6125.JPG', $img . 'atlas-IMG_1265D.JPG'],
                        'desc' => 'Máy nén khí hiệu Atlas Copco là nhà sản xuất hàng đầu về khí nén. Ứng dụng cho các ngành công nghiệp nặng, công nghiệp chế biến, khai thác mỏ.',
                        'content' => '<p>Máy nén khí hiệu Atlas Copco là nhà sản xuất hàng đầu về khí nén. Ứng dụng cho các ngành công nghiệp nặng, công nghiệp chế biến, khai thác mỏ.</p>'
                            . '<p>Phụ tùng cho các dòng máy Atlas Copco:</p>'
                            . '<ul><li>Máy nén khí trục vít.</li><li>Máy nén khí Piston.</li><li>Máy nén khí không dầu.</li></ul>'
                            . '<p>Phụ tùng chính hãng Atlas Copco, xuất xứ EU, mới 100%.</p>'
                            . '<p><img alt="Máy nén khí cố định Atlas Copco" src="' . $img . 'atlas-IMG_6125.JPG" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Hãng', 'detail' => 'Atlas Copco'],
                            ['title' => 'Dòng máy', 'detail' => 'Trục vít, Piston, không dầu'],
                            ['title' => 'Tình trạng', 'detail' => 'Chính hãng, mới 100%'],
                            ['title' => 'Xuất xứ', 'detail' => 'EU'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Máy khoan cầm tay khí nén BIG STONE KOREA',
                'content' => 'Máy khoan cầm tay khí nén BIG STONE KOREA, OEM cho các hãng Sandvik, Toyo, Furukawa.',
                'avatar' => $img . '13-leg_drill_big-stone.jpg',
                'types' => [
                    'Máy khoan cầm tay',
                ],
                'products' => [
                    [
                        'name' => 'Máy khoan cầm tay khí nén BIG STONE KOREA',
                        'type' => 'Máy khoan cầm tay',
                        'origin' => 'Hàn Quốc',
                        'images' => [$img . '13-leg_drill_big-stone.jpg', $img . '13-Leg_drill-322d.jpg'],
                        'desc' => 'Máy khoan cầm tay khí nén BIG STONE KOREA, dùng trong khai thác mỏ và công trình. Liên hệ LIEN AN JSC để được tư vấn model và báo giá.',
                        'content' => '<p>Máy khoan cầm tay khí nén BIG STONE KOREA.</p>'
                            . '<p>LIEN AN JSC phân phối máy khoan cầm tay khí nén BIG STONE KOREA, gồm các model như BRD 322D, máy khoan cầm tay 6D, BRD16C, BRD24C.</p>'
                            . '<p><img alt="Máy khoan cầm tay khí nén BIG STONE KOREA" src="' . $img . '13-leg_drill_big-stone.jpg" /></p>'
                            . '<p><img alt="Máy khoan cầm tay BRD 322D" src="' . $img . '13-Leg_drill-322d.jpg" /></p>'
                            . '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>',
                        'specs' => [
                            ['title' => 'Hãng', 'detail' => 'BIG STONE KOREA'],
                            ['title' => 'Loại', 'detail' => 'Máy khoan cầm tay khí nén'],
                            ['title' => 'Model tham chiếu', 'detail' => 'BRD 322D, 6D, BRD16C, BRD24C'],
                            ['title' => 'Xuất xứ', 'detail' => 'Hàn Quốc'],
                        ],
                    ],
                ],
            ],
        ];

        $skuIndex = 1;

        foreach ($catalog as $sort => $cateData) {
            $cate = new Category();
            $cate->quiz_id = 0;
            $cate->language = 0;
            $cate->name = $this->lang($cateData['name']);
            $cate->slug = to_slug($cateData['name']);
            $cate->content = $cateData['content'];
            $cate->status = 1;
            $cate->sort = $sort + 1;
            $cate->avatar = $cateData['avatar'];
            $cate->imagehome = json_encode([$cateData['avatar']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $cate->created_at = $now;
            $cate->updated_at = $now;
            $cate->save();

            $typesByName = [];
            foreach ($cateData['types'] as $typeName) {
                $type = new TypeProduct();
                $type->quiz_id = 0;
                $type->language = 0;
                $type->name = $this->lang($typeName);
                $type->slug = to_slug($typeName);
                $type->content = $typeName;
                $type->cate_id = $cate->id;
                $type->cate_slug = $cate->slug;
                $type->avatar = $cate->avatar;
                $type->status = 1;
                $type->created_at = $now;
                $type->updated_at = $now;
                $type->save();
                $typesByName[$typeName] = $type;
            }
            $fallbackType = reset($typesByName);

            foreach ($cateData['products'] as $item) {
                $type = $typesByName[$item['type'] ?? ''] ?? $fallbackType;

                $product = new Product();
                $product->sku = 'LA-' . str_pad((string) $skuIndex, 3, '0', STR_PAD_LEFT);
                $product->name = $item['name'];
                $product->seo_title = $item['name'] . ' | LIEN AN JSC';
                $product->slug = to_slug($item['name']);
                $product->meta_description = $item['desc'];
                $product->focus_keyword = $item['name'];
                $product->price = 0;
                $product->discount = 0;
                $product->images = json_encode($item['images'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $product->description = $this->lang($item['desc']);
                $product->content = $this->lang($item['content']);
                $product->category = $cate->id;
                $product->cate_slug = $cate->slug;
                $product->type_cate = $type->id;
                $product->type_slug = $type->slug;
                $product->type_two = null;
                $product->type_two_slug = '';
                $product->origin = $item['origin'];
                $product->thickness = '';
                $product->status_variant = 0;
                $product->status = 1;
                $product->qty = 50;
                $product->discountStatus = 0;
                $product->home_status = 1;
                $product->tags = json_encode(['LIEN AN JSC'], JSON_UNESCAPED_UNICODE);
                $product->size = json_encode($item['specs'], JSON_UNESCAPED_UNICODE);
                $product->variant = json_encode([]);
                $product->preserve = json_encode([]);
                $product->created_at = $now;
                $product->updated_at = $now;
                $product->save();
                $skuIndex++;
            }
        }
    }

    private function lang($text)
    {
        return json_encode([
            ['lang_code' => 'vi', 'content' => $text],
        ], JSON_UNESCAPED_UNICODE);
    }

    private function contentWithSpecs($intro, array $rows, array $images)
    {
        $html = '<p>' . e($intro) . '</p>';
        $html .= '<p><strong>THÔNG SỐ KỸ THUẬT CƠ BẢN</strong></p>';
        $html .= '<table border="1" cellpadding="6" cellspacing="0"><tbody>';
        foreach ($rows as $row) {
            $html .= '<tr><td>' . e($row[0]) . '</td><td>' . e($row[1]) . '</td></tr>';
        }
        $html .= '</tbody></table>';
        foreach ($images as $src) {
            $html .= '<p><img alt="" src="' . e($src) . '" /></p>';
        }
        $html .= '<p>Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.</p>';
        return $html;
    }
}
