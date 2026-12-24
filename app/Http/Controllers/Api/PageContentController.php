<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\PageContent;
use App\models\language\Language;

class PageContentController extends Controller
{
    public function create(Request $request,PageContent $page_content)
    {
        $page_content->savePageContent($request);
        return response()->json([
            'message' => 'Success'
        ]);
    }
    public function list(Request $request)
    {
    	$keyword = $request->keyword;
        $query = PageContent::orderBy('id','DESC')->where('language','vi');
        if($keyword != ""){
            $quizIds = PageContent::where('title', 'LIKE', '%'.$keyword.'%')->pluck('quiz_id');
            $query->whereIn('quiz_id', $quizIds);
        }
        $data = $query->get()->map(function ($item) {
            $item->title_json = $this->titleJson($item->quiz_id);
            return $item;
        });
        return response()->json([
            'data' => $data,
            'message' => 'success'
        ]);
    }
    public function edit($quiz_id, $language = 'vi')
    {
        $rows = PageContent::where('quiz_id', $quiz_id)->get();
        $primary = $rows->firstWhere('language', 'vi') ?: $rows->first();
        if (!$primary) {
            return response()->json([
                'data' => null,
                'message' => 'success'
            ]);
        }

        $languages = Language::where('status', 1)->orderBy('priority', 'ASC')->get();
        if ($languages->isEmpty()) {
            $languages = Language::orderBy('priority', 'ASC')->get();
        }

        $title = [];
        $content = [];
        $description = [];
        foreach ($languages as $lang) {
            $row = $rows->firstWhere('language', $lang->code);
            $title[] = [
                'lang_code' => $lang->code,
                'content' => $row ? (string) $row->title : '',
            ];
            $content[] = [
                'lang_code' => $lang->code,
                'content' => $row ? (string) $row->content : '',
            ];
            $description[] = [
                'lang_code' => $lang->code,
                'content' => $row ? (string) $row->description : '',
            ];
        }

        $primary->title = $title;
        $primary->content = $content;
        $primary->description = $description;
        $primary->title_json = $this->titleJson($quiz_id);

        return response()->json([
            'data' => $primary,
            'message' => 'success'
        ]);
    }
    public function deletePageContent($quiz_id)
    {
        $query = PageContent::where('quiz_id',$quiz_id)->get();
        foreach($query as $item){
            $data = PageContent::find($item->id);
            $data->delete();
        }
        return response()->json([
            'message' => 'success'
        ]);
    }

    private function titleJson($quizId)
    {
        return PageContent::where('quiz_id', $quizId)
            ->orderByRaw("FIELD(language, 'vi', 'en-US', 'en')")
            ->get(['language', 'title'])
            ->map(function ($row) {
                return [
                    'lang_code' => $row->language,
                    'content' => $row->title,
                ];
            })
            ->values()
            ->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
