<?php

namespace App\Http\Middleware;

use Closure;
use Session;
use App\models\frontend\Language;

class SessionCheckLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $activeCodes = [];
        try {
            $activeCodes = Language::where('status', 1)->pluck('code')->all();
        } catch (\Throwable $e) {
            $activeCodes = [];
        }

        $default = config('app.locale', 'vi');
        $code = Session::get('locale');
        if (!$code || ($activeCodes && !in_array($code, $activeCodes, true))) {
            $code = in_array($default, $activeCodes, true) || !$activeCodes ? $default : $activeCodes[0];
            Session::put('locale', $code);
        }

        app()->setLocale($code);

        return $next($request);
    }
}
