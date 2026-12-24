<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\PageContent;
use Session;

class PageContentController extends Controller
{
    public function detail($slug)
    {
    	$language_current = currentLocale();
    	$data['pagecontentdetail'] = PageContent::where([
            'language' => $language_current,
            'slug' => $slug,
            'status' => 1,
        ])->first();
        if (!$data['pagecontentdetail']) {
            $data['pagecontentdetail'] = PageContent::where([
                'slug' => $slug,
                'status' => 1,
            ])->orderByRaw("FIELD(language, 'vi', 'en-US', 'en')")->first();
        }
        if (!$data['pagecontentdetail']) {
            abort(404);
        }
    	return view('pageContent',$data);
    }
}
