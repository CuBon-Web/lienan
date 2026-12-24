<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MakeProductNamesMultilingual extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('products') || !Schema::hasColumn('products', 'name')) {
            return;
        }

        DB::statement('ALTER TABLE `products` MODIFY `name` TEXT NULL');

        $products = DB::table('products')->select('id', 'name')->get();
        foreach ($products as $product) {
            $raw = $product->name;
            $decoded = json_decode((string) $raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded[0]['lang_code'])) {
                continue;
            }

            $vi = trim((string) $raw);
            $en = '';
            if ($vi !== '' && Schema::hasTable('language_static_by_lang')) {
                $en = (string) DB::table('language_static_by_lang')
                    ->where('languageCode', 'en-US')
                    ->where('languageStaticKey', $vi)
                    ->value('languageValue');
            }

            DB::table('products')->where('id', $product->id)->update([
                'name' => json_encode([
                    ['lang_code' => 'vi', 'content' => $vi],
                    ['lang_code' => 'en-US', 'content' => $en],
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        }
    }

    public function down()
    {
        if (!Schema::hasTable('products') || !Schema::hasColumn('products', 'name')) {
            return;
        }

        $products = DB::table('products')->select('id', 'name')->get();
        foreach ($products as $product) {
            $decoded = json_decode((string) $product->name, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                continue;
            }
            $plain = '';
            foreach ($decoded as $entry) {
                if (is_array($entry) && ($entry['lang_code'] ?? '') === 'vi') {
                    $plain = (string) ($entry['content'] ?? '');
                    break;
                }
            }
            if ($plain === '' && isset($decoded[0]['content'])) {
                $plain = (string) $decoded[0]['content'];
            }
            DB::table('products')->where('id', $product->id)->update([
                'name' => mb_substr($plain, 0, 255),
            ]);
        }

        DB::statement('ALTER TABLE `products` MODIFY `name` VARCHAR(255) NULL');
    }
}
