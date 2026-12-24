<?php
if (!function_exists('handle')) {
    function handle($request)
    {
        $input = $request->all();
        if ($input) {
            array_walk_recursive($input, function (&$item) {
                $item = trim($item);
                $item = ($item == "") ? null : $item;
            });
            $request->merge($input);
        }
        return $request->all();
    }
}
if(!function_exists('uploadImage')){
    function uploadImage($img){
        $nameAvatar = rand().$img->getClientOriginalName();
        $img->move('uploads/customer/', $nameAvatar);
        return '/uploads/customer/'.$nameAvatar;
    }
}
if(!function_exists('checkExistCompare')){
    function checkExistCompare($id){
        $compare = session()->get('compareProduct', []);
        if(isset($compare[$id])){
            return true;
        }else{
            return false;
        }
    }
}
if(!function_exists('stripVN')){
    function stripVN($str) {
        $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
        $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
        $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
        $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
        $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $str);
        $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
        $str = preg_replace("/(đ)/", 'd', $str);
    
        $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
        $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
        $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
        $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
        $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
        $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $str);
        $str = preg_replace("/(Đ)/", 'D', $str);
        return $str;
    }
}
if(!function_exists('get_price_variant')){
    function get_price_variant($proid){
        $data = new \App\models\VariantSkuValue();
        return $data->getPriceProductVariant($proid);
    }
}
if (!function_exists('getConfig')) {
    function getConfig($key)
    {
        $setting = new \App\models\Client\Setting();
        return $setting->getValue($key);
    }
}

if (!function_exists('currentLocale')) {
    function currentLocale()
    {
        $code = Session::get('locale');
        if (!$code) {
            $code = app()->getLocale() ?: 'vi';
            Session::put('locale', $code);
        }
        return $code;
    }
}
if (!function_exists('forgetLanguageCache')) {
    function forgetLanguageCache()
    {
        $codes = ['vi', 'en', 'en-US'];
        try {
            $codes = array_unique(array_merge($codes, \App\models\language\Language::pluck('code')->all()));
        } catch (\Throwable $e) {
        }
        foreach ($codes as $code) {
            Cache::forget('language_static_map_' . $code);
            Cache::forget('language_static_defaults');
        }
        Cache::forget('languages');
    }
}
if (!function_exists('getLanguage')) {
    function getLanguage($key)
    {
        if ($key === null || $key === '') {
            return '';
        }
        $key = (string) $key;
        $code = currentLocale();
        $map = Cache::remember('language_static_map_' . $code, 86400, function () use ($code) {
            return \App\models\frontend\LanguageStaticByLang::where('languageCode', $code)
                ->pluck('languageValue', 'languageStaticKey')
                ->toArray();
        });
        if (isset($map[$key]) && $map[$key] !== null && $map[$key] !== '') {
            return $map[$key];
        }
        $defaults = Cache::remember('language_static_defaults', 86400, function () {
            return \App\models\language\LanguageStatic::pluck('languageDefaultValue', 'languageKey')->toArray();
        });
        if (isset($defaults[$key]) && $defaults[$key] !== null && $defaults[$key] !== '') {
            return $defaults[$key];
        }
        $defaultKey = array_search($key, $defaults, true);
        if ($defaultKey !== false) {
            if (isset($map[$defaultKey]) && $map[$defaultKey] !== null && $map[$defaultKey] !== '') {
                return $map[$defaultKey];
            }
            return $defaults[$defaultKey];
        }
        $fallback = config('app.locale', 'vi');
        if ($code !== $fallback) {
            $fallbackMap = Cache::remember('language_static_map_' . $fallback, 86400, function () use ($fallback) {
                return \App\models\frontend\LanguageStaticByLang::where('languageCode', $fallback)
                    ->pluck('languageValue', 'languageStaticKey')
                    ->toArray();
            });
            if (isset($fallbackMap[$key]) && $fallbackMap[$key] !== null && $fallbackMap[$key] !== '') {
                return $fallbackMap[$key];
            }
            if ($defaultKey !== false && isset($fallbackMap[$defaultKey]) && $fallbackMap[$defaultKey] !== null && $fallbackMap[$defaultKey] !== '') {
                return $fallbackMap[$defaultKey];
            }
        }
        return $key;
    }
}
if (!function_exists('cmsText')) {
    function cmsText($value)
    {
        $text = languageName($value);
        if ($text === null || $text === '') {
            return '';
        }
        $plain = trim(html_entity_decode(strip_tags((string) $text), ENT_QUOTES, 'UTF-8'));
        if ($plain === '') {
            return $text;
        }
        $translated = getLanguage($plain);
        if ($translated === $plain && preg_match('/^(.+?)\s+\|\s+(.+)$/u', $plain, $seoMatch)) {
            $head = trim($seoMatch[1]);
            $translatedHead = getLanguage($head);
            if ($translatedHead !== $head) {
                $translated = $translatedHead . ' | ' . trim($seoMatch[2]);
            }
        }
        if ($translated !== $plain) {
            if ($text === $plain) {
                return $translated;
            }
            return str_replace($plain, $translated, $text);
        }
        $translatedKey = getLanguage($text);
        return $translatedKey !== $text ? $translatedKey : $text;
    }
}
if(!function_exists('toArrayLanguage')){
    function toArrayLanguage($value){
        $code = currentLocale();
        $arr = [];
        $obj = new stdClass();
        $obj->lang_code = $code;
        $obj->content = $value;
        $arr[] = $obj;
        return json_encode($arr);
    }
}
if(!function_exists('languageName')){
    function languageName($arrName){
        $decodeUnicodeEscapes = function ($value) {
            if (!is_string($value) || $value === '') {
                return $value;
            }

            if (strpos($value, '\u') === false) {
                return $value;
            }

            $decoded = json_decode('"' . addcslashes($value, "\\\"/\n\r\t\f\b") . '"');
            return is_string($decoded) ? $decoded : $value;
        };

        if ($arrName === null || $arrName === '') {
            return '';
        }

        $suffix = '';
        if (is_array($arrName)) {
            $arr = $arrName;
        } elseif (is_object($arrName)) {
            $arr = [$arrName];
        } else {
            $raw = (string) $arrName;
            $arr = json_decode($raw);
            // Legacy values may be multilingual JSON with a plain suffix like " (Copy)".
            if ((json_last_error() !== JSON_ERROR_NONE || !is_array($arr))
                && preg_match('/^\s*(\[[\s\S]*?\])(.*)$/u', $raw, $jsonMatch)
            ) {
                $arr = json_decode($jsonMatch[1]);
                if (json_last_error() === JSON_ERROR_NONE && is_array($arr)) {
                    $suffix = trim($jsonMatch[2]);
                }
            }
            // Fallback for plain text values that are not JSON multilingual payloads.
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($arr)) {
                return $decodeUnicodeEscapes($raw);
            }
        }

        $withSuffix = function ($value) use ($decodeUnicodeEscapes, $suffix) {
            $text = $decodeUnicodeEscapes($value ?? '');
            if ($suffix === '') {
                return $text;
            }
            return trim($text . ' ' . $suffix);
        };

        $code = currentLocale();
        $matchedEmpty = false;
        foreach($arr as $item){
            $itemCode = null;
            $itemContent = '';
            if (is_object($item) && isset($item->lang_code)) {
                $itemCode = $item->lang_code;
                $itemContent = $item->content ?? '';
            } elseif (is_array($item) && isset($item['lang_code'])) {
                $itemCode = $item['lang_code'];
                $itemContent = $item['content'] ?? '';
            }
            if ($itemCode == $code) {
                if (trim((string) $itemContent) !== '') {
                    return $withSuffix($itemContent);
                }
                $matchedEmpty = true;
            }
        }
        // Fallback to first non-empty item when locale entry is missing or blank.
        foreach($arr as $item){
            $itemContent = '';
            if (is_object($item)) {
                $itemContent = $item->content ?? '';
            } elseif (is_array($item)) {
                $itemContent = $item['content'] ?? '';
            }
            if (trim((string) $itemContent) !== '') {
                return $withSuffix($itemContent);
            }
        }
        if ($matchedEmpty) {
            return $withSuffix('');
        }
        return $decodeUnicodeEscapes((string) $arrName);
    }
}

if (!function_exists('firstBeforeAfterImage')) {
    /**
     * Lấy path ảnh từ dữ liệu before/after (JSON mảng cặp, mảng PHP, hoặc path string).
     *
     * @param mixed  $imageData  JSON string | array | object
     * @param int    $index      Chỉ số cặp ảnh (mặc định 0 = cặp đầu tiên)
     * @param string $prefer     'after' hoặc 'before' — ưu tiên ảnh nào trước
     * @return string            Đường dẫn ảnh hoặc chuỗi rỗng
     */
    function firstBeforeAfterImage($imageData, $index = 0, $prefer = 'after')
    {
        if ($imageData === null || $imageData === '') {
            return '';
        }

        $pairs = $imageData;
        if (is_string($imageData)) {
            $decoded = json_decode($imageData, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $pairs = $decoded;
            } elseif (strpos($imageData, '/') !== false) {
                return $imageData;
            } else {
                return '';
            }
        }

        if (!is_array($pairs) || !isset($pairs[$index])) {
            return '';
        }

        $pair = $pairs[$index];
        if (is_string($pair)) {
            return $pair;
        }
        if (!is_array($pair)) {
            return '';
        }

        $primary   = $prefer === 'before' ? 'before' : 'after';
        $secondary = $prefer === 'before' ? 'after' : 'before';

        return $pair[$primary] ?? $pair[$secondary] ?? '';
    }
}

if(!function_exists('checkExistCart')){
    function checkExistCart($proid){
        $cart = Session::get('cart', []);
        foreach($cart as $item){
            if($item['idpro'] == $proid){
                return true;
            }else{
                return false;
            }
        }
    }
}
if (!function_exists('getMenu')) {
    function getMenu($position)
    {
        $data = [];
        $menu = new \App\models\Client\Menu();
        $menuGroup = new \App\models\Client\MenuGroup();
        $result = $menuGroup->getMenuPosition($position);
        foreach ($result as $i => $item) {
            $data[$i] = $menu->getTree(1, $item['id'], getConfig('config_logo'));
        }
        return $data;
    }
}

if (!function_exists('getActiveLanguages')) {
    function getActiveLanguages()
    {
        $language = new \App\models\frontend\Language();
        $data = $language->getLanguages();
        return $data;
    }
}

if (!function_exists('getCurrentLang')) {

    function getCurrentLang()
    {
        return currentLocale();
    }
}

if (!function_exists('shorten_string')) {
    function shorten_string($string, $words = 50)
    {
        $string = preg_replace('/(?<=\S,)(?=\S)/', ' ', $string);
        $string = str_replace("\n", " ", $string);
        $array = explode(" ", $string);
        if (count($array) <= $words) {
            $retval = $string;
        } else {
            array_splice($array, $words);
            $retval = implode(" ", $array) . " ...";
        }
        return $retval;
    }
}

if(!function_exists('to_slug')){
    function to_slug($str){
        $str = trim(mb_strtolower($str));
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
        $str = preg_replace('/([\s]+)/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);
        return trim($str, '-');
    }
}

if (!function_exists('resizeImage')) {
    function resizeImage($originalImagePath, $newImagePath, $width = 50, $height = 50)
    {
        $name = preg_split('/[\/]+/', $originalImagePath);
        if (!file_exists('cache/' . $name[0] . '/' . $name[1])) {
            mkdir('cache/' . $name[0] . '/' . $name[1], 0777, true);
        }
        if (file_exists($originalImagePath)) {
            if (!file_exists($newImagePath)) {
                $image = imagecreatefromstring(file_get_contents($originalImagePath));
                $thumb_width = $width;
                $thumb_height = $height;
                $width = imagesx($image);
                $height = imagesy($image);
                $original_aspect = $width / $height;
                $thumb_aspect = $thumb_width / $thumb_height;
                if ($original_aspect >= $thumb_aspect) {
                    $new_height = $thumb_height;
                    $new_width = $width / ($height / $thumb_height);
                } else {
                    $new_width = $thumb_width;
                    $new_height = $height / ($width / $thumb_width);
                }
                $thumb = imagecreatetruecolor($thumb_width, $thumb_height);
                imagecopyresampled($thumb,
                    $image,
                    0 - ($new_width - $thumb_width) / 2,
                    0 - ($new_height - $thumb_height) / 2,
                    0, 0,
                    $new_width, $new_height,
                    $width, $height);
                imagejpeg($thumb, $newImagePath, 80);
            }
        }
    }
}
if (!function_exists('r2_mime_type_for_path')) {
    function r2_mime_type_for_path($filePath)
    {
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $map = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'html' => 'text/html',
            'htm' => 'text/html',
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject',
            'ico' => 'image/x-icon',
            'map' => 'application/json',
        ];

        if (isset($map[$ext])) {
            return $map[$ext];
        }

        if (is_file($filePath) && function_exists('mime_content_type')) {
            $detected = mime_content_type($filePath);
            if ($detected && $detected !== 'text/plain') {
                return $detected;
            }
        }

        return 'application/octet-stream';
    }
}
if (!function_exists('r2_asset')) {
    function r2_asset($path)
    {
        $base = config('filesystems.disks.r2.url');
        if (!$base) {
            return asset(ltrim($path, '/'));
        }

        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}
if (!function_exists('lazy_img')) {
    /**
     * @param string $src
     * @param string $alt
     * @param array $options eager, class, width, height, lazy
     */
    function lazy_img($src, $alt = '', $options = [])
    {
        return view('partials.img', array_merge([
            'src' => $src,
            'alt' => $alt,
        ], $options))->render();
    }
}
if (!function_exists('static_bg')) {
    /** data-background URL for theme static images (R2 when configured). */
    function static_bg($path)
    {
        $path = ltrim($path, '/');
        if (strpos($path, 'frontend/') === 0) {
            return r2_asset($path);
        }

        return url($path);
    }
}
if (!function_exists('seo_canonical_url')) {
    /** Canonical URL without query/tracking params. */
    function seo_canonical_url(?string $override = null): string
    {
        if ($override) {
            return $override;
        }

        return url()->current();
    }
}
if (!function_exists('seo_is_noindex_route')) {
    function seo_is_noindex_route(): bool
    {
        $routeName = optional(request()->route())->getName();

        $noindexRoutes = [
            'login', 'postlogin', 'register', 'postRegister', 'logout',
            'listCart', 'checkout', 'postBill', 'orderSuccess',
            'payos.return', 'payos.cancel', 'payos.webhook',
            'accoungOrder', 'accoungOrderDetail',
            'filterProduct', 'search_result', 'autosearchcomplete',
            'compareList', 'compareProduct', 'removeCompare',
            'buildPc', 'renderProductBuild', 'addProductBuildPc',
            'removeItemBuild', 'plusQtyItemBuild', 'mineQtyItemBuild', 'addBuildToCart',
            'quickview', 'loginGoogle', 'loginFacebook',
            'getSku', 'typeproduct', 'district', 'sendmail',
            'add.to.cart', 'update.cart', 'remove.from.cart', 'languages',
        ];

        if ($routeName && in_array($routeName, $noindexRoutes, true)) {
            return true;
        }

        $path = trim(request()->path(), '/');
        $noindexPrefixes = [
            'crm', 'admin', 'api', 'clear-cache', 'auth',
            'account', 'payos', 'quickview', 'gio-hang', 'thanh-toan',
            'dang-nhap', 'dang-ky', 'dat-hang-thanh-cong',
        ];

        foreach ($noindexPrefixes as $prefix) {
            if ($path === $prefix || strpos($path, $prefix . '/') === 0) {
                return true;
            }
        }

        return false;
    }
}
if (!function_exists('seo_robots_directive')) {
    function seo_robots_directive(): string
    {
        if (seo_is_noindex_route()) {
            return 'noindex, nofollow';
        }

        $page = (int) request()->get('page', 1);
        if ($page > 1) {
            return 'noindex, follow';
        }

        return 'index, follow';
    }
}
