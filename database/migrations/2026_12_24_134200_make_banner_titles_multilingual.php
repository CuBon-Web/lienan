<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MakeBannerTitlesMultilingual extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('banners')) {
            return;
        }

        if (Schema::hasColumn('banners', 'title')) {
            DB::statement('ALTER TABLE `banners` MODIFY `title` TEXT NULL');
        }

        $banners = DB::table('banners')->select('id', 'title', 'description')->get();
        foreach ($banners as $banner) {
            DB::table('banners')->where('id', $banner->id)->update([
                'title' => $this->toJson($banner->title),
                'description' => $this->toJson($banner->description),
            ]);
        }
    }

    public function down()
    {
        if (!Schema::hasTable('banners')) {
            return;
        }

        $banners = DB::table('banners')->select('id', 'title', 'description')->get();
        foreach ($banners as $banner) {
            DB::table('banners')->where('id', $banner->id)->update([
                'title' => mb_substr($this->plainVi($banner->title), 0, 255),
                'description' => $this->plainVi($banner->description),
            ]);
        }

        if (Schema::hasColumn('banners', 'title')) {
            DB::statement('ALTER TABLE `banners` MODIFY `title` VARCHAR(255) NULL');
        }
    }

    private function toJson($value)
    {
        $raw = (string) $value;
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded[0]['lang_code'])) {
            return json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $vi = $raw;
        $plain = trim(html_entity_decode(strip_tags($vi), ENT_QUOTES, 'UTF-8'));
        $en = '';
        if ($plain !== '' && Schema::hasTable('language_static_by_lang')) {
            $en = (string) DB::table('language_static_by_lang')
                ->where('languageCode', 'en-US')
                ->where('languageStaticKey', $plain)
                ->value('languageValue');
            if ($en === '' && $plain !== $vi) {
                $en = (string) DB::table('language_static_by_lang')
                    ->where('languageCode', 'en-US')
                    ->where('languageStaticKey', trim($vi))
                    ->value('languageValue');
            }
        }

        return json_encode([
            ['lang_code' => 'vi', 'content' => $vi],
            ['lang_code' => 'en-US', 'content' => $en],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function plainVi($value)
    {
        $decoded = json_decode((string) $value, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return (string) $value;
        }
        foreach ($decoded as $entry) {
            if (is_array($entry) && ($entry['lang_code'] ?? '') === 'vi') {
                return (string) ($entry['content'] ?? '');
            }
        }
        return (string) ($decoded[0]['content'] ?? '');
    }
}
