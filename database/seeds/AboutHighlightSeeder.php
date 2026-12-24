<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutHighlightSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('about_highlights')->truncate();
        DB::table('about_highlights')->insert([
            [
                'title' => $this->jsonText('Phụ tùng máy khoan thủy lực', 'Hydraulic drilling spare parts'),
                'description' => $this->jsonText(
                    'Cung cấp phụ tùng các dòng máy khoan xoay, đập đỉnh hiệu Epiroc, Sandvik, Junjin.',
                    'Supply spare parts for rotary and top-hammer drilling rigs from Epiroc, Sandvik and Junjin.'
                ),
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Máy nén khí công nghiệp', 'Industrial air compressors'),
                'description' => $this->jsonText(
                    'Giải pháp khí nén Atlas Copco và Sullair cho ngành công nghiệp và khai thác mỏ.',
                    'Atlas Copco and Sullair compressed-air solutions for industry and mining.'
                ),
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Phụ tùng máy xây dựng Volvo', 'VOLVO construction equipment parts'),
                'description' => $this->jsonText(
                    'Phụ tùng chính hãng và OEM cho máy xúc đào, máy xúc lật và xe tải khung mềm Volvo.',
                    'Genuine and OEM parts for Volvo excavators, wheel loaders and articulated haulers.'
                ),
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => $this->jsonText('Bảo trì và đại tu máy nén khí', 'Compressor maintenance and overhaul'),
                'description' => $this->jsonText(
                    'Đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì các dòng máy nén khí Atlas Copco.',
                    'Our technical team supports maintenance of Atlas Copco air compressors.'
                ),
                'sort' => 4,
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
