<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\models\frontend\Language;

class LanguageController extends Controller
{
    public function index(Request $request)
    {
        return $this->switchLanguage($request->code);
    }

    public function switchLanguage($code)
    {
        $code = trim((string) $code);
        $active = Language::where('status', 1)->pluck('code')->all();
        if ($code !== '' && in_array($code, $active, true)) {
            Session::put('locale', $code);
            app()->setLocale($code);
        }

        return redirect()->back();
    }
}
