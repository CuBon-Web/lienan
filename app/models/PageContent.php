<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use App\models\language\Language;

class PageContent extends Model
{
    protected $table = "page_contents";
    public function rule()
    {
        
    }
    public function savePageContent($request)
    {
        $languages = Language::where('status', 1)->orderBy('priority', 'ASC')->get();
        if ($languages->isEmpty()) {
            $languages = Language::orderBy('priority', 'ASC')->get();
        }

        $quizId = $request->quiz_id;
        $isUpdate = $quizId !== null && $quizId !== '';
        if (!$isUpdate) {
            $quizId = ((int) PageContent::max('quiz_id')) + 1;
        }

        $primaryTitle = $this->langValue($request->title, 'vi');
        $slug = $isUpdate
            ? (PageContent::where('quiz_id', $quizId)->where('language', 'vi')->value('slug') ?: to_slug($primaryTitle))
            : to_slug($primaryTitle);
        $image = is_array($request->image) ? json_encode($request->image) : $request->image;
        $saved = null;

        foreach ($languages as $language) {
            $code = $language->code;
            $query = PageContent::where([
                'quiz_id' => $quizId,
                'language' => $code,
            ])->first();

            if (!$query) {
                $query = new PageContent();
                $query->quiz_id = $quizId;
                $query->language = $code;
            }

            $fallbackTitle = $primaryTitle;
            $fallbackContent = $this->langValue($request->content, 'vi');
            $fallbackDescription = $this->langValue($request->description, 'vi');

            $query->title = $this->langValue($request->title, $code, $fallbackTitle);
            $query->content = $this->langValue($request->content, $code, $fallbackContent);
            $query->description = $this->langValue($request->description, $code, $fallbackDescription);
            $query->status = $request->status;
            $query->type = $request->type;
            $query->image = $image;
            $query->slug = $slug;
            $query->save();
            $saved = $query;
        }

        return $saved;
    }

    private function langValue($value, $code, $fallback = '')
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                $item = (array) $item;
                if (($item['lang_code'] ?? '') === $code) {
                    $content = $item['content'] ?? '';
                    return trim((string) $content) !== '' ? $content : $fallback;
                }
            }
            if ($code === 'vi' && isset($value[0])) {
                $first = (array) $value[0];
                return $first['content'] ?? $fallback;
            }
            return $fallback;
        }

        if (is_string($value) && $value !== '') {
            return $value;
        }

        return $fallback;
    }
}
