<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MakeAboutHighlightsMultilingual extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('about_highlights')) {
            return;
        }

        if (Schema::hasColumn('about_highlights', 'title')) {
            DB::statement('ALTER TABLE `about_highlights` MODIFY `title` TEXT NULL');
        }

        $rows = DB::table('about_highlights')->select('id', 'title', 'description')->get();
        foreach ($rows as $row) {
            DB::table('about_highlights')->where('id', $row->id)->update([
                'title' => $this->toJson($row->title),
                'description' => $this->toJson($row->description),
            ]);
        }
    }

    public function down()
    {
        if (!Schema::hasTable('about_highlights')) {
            return;
        }

        $rows = DB::table('about_highlights')->select('id', 'title', 'description')->get();
        foreach ($rows as $row) {
            DB::table('about_highlights')->where('id', $row->id)->update([
                'title' => mb_substr($this->plainVi($row->title), 0, 191),
                'description' => $this->plainVi($row->description),
            ]);
        }

        if (Schema::hasColumn('about_highlights', 'title')) {
            DB::statement('ALTER TABLE `about_highlights` MODIFY `title` VARCHAR(191) NOT NULL DEFAULT \'\'');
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
