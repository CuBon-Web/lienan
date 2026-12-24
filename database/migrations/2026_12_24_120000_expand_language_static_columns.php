<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExpandLanguageStaticColumns extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE `language_static` MODIFY `languageKey` VARCHAR(255) NOT NULL, MODIFY `languageDefaultValue` TEXT NULL');
        DB::statement('ALTER TABLE `language_static_by_lang` MODIFY `languageStaticKey` VARCHAR(255) NOT NULL, MODIFY `languageValue` TEXT NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE `language_static` MODIFY `languageKey` VARCHAR(50) NOT NULL, MODIFY `languageDefaultValue` VARCHAR(300) NULL');
        DB::statement('ALTER TABLE `language_static_by_lang` MODIFY `languageStaticKey` VARCHAR(50) NOT NULL, MODIFY `languageValue` VARCHAR(300) NULL');
    }
}
