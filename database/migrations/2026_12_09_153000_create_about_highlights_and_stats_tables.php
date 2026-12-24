<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAboutHighlightsAndStatsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('about_highlights')) {
            Schema::create('about_highlights', function (Blueprint $table) {
                $table->id();
                $table->string('title')->default('');
                $table->text('description')->nullable();
                $table->unsignedSmallInteger('sort')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });

            DB::table('about_highlights')->insert([
                [
                    'title' => 'Phụ tùng máy khoan thủy lực',
                    'description' => 'Cung cấp phụ tùng các dòng máy khoan xoay, đập đỉnh hiệu Epiroc, Sandvik, Junjin.',
                    'sort' => 1,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Máy nén khí công nghiệp',
                    'description' => 'Giải pháp khí nén Atlas Copco và Sullair cho ngành công nghiệp và khai thác mỏ.',
                    'sort' => 2,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Phụ tùng máy xây dựng Volvo',
                    'description' => 'Phụ tùng chính hãng và OEM cho máy xúc đào, máy xúc lật và xe tải khung mềm Volvo.',
                    'sort' => 3,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Bảo trì và đại tu máy nén khí',
                    'description' => 'Đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì các dòng máy nén khí Atlas Copco.',
                    'sort' => 4,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (!Schema::hasTable('about_stats')) {
            Schema::create('about_stats', function (Blueprint $table) {
                $table->id();
                $table->string('value', 50)->default('');
                $table->string('suffix', 20)->nullable();
                $table->string('label')->default('');
                $table->unsignedSmallInteger('sort')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });

            DB::table('about_stats')->insert([
                [
                    'value' => '2010',
                    'suffix' => '',
                    'label' => 'Năm thành lập',
                    'sort' => 1,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'value' => '16',
                    'suffix' => '+',
                    'label' => 'Năm kinh nghiệm',
                    'sort' => 2,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'value' => '4',
                    'suffix' => '',
                    'label' => 'Nhóm sản phẩm chính',
                    'sort' => 3,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'value' => '2',
                    'suffix' => '',
                    'label' => 'Cơ sở tại Hà Nội',
                    'sort' => 4,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('about_highlights');
        Schema::dropIfExists('about_stats');
    }
}
