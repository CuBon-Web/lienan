<?php

namespace App\Http\Controllers\Api\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\website\Banner;

class BannerController extends Controller
{
    public function createOrUpdate(Request $request)
    {
    	if($request->data){
    		Banner::truncate();

	    	foreach ($request->data as $key => $value) {
                $type = isset($value['type']) && $value['type'] === 'youtube' ? 'youtube' : 'image';

		    		Banner::create([
                    'image' => $value['image'] ?? '',
                    'type' => $type,
                    'video_url' => $type === 'youtube' ? ($value['video_url'] ?? '') : null,
                    'status' => $value['status'],
                    'title' => $this->encodeMultilingual($value['title'] ?? ''),
                    'description' => $this->encodeMultilingual($value['description'] ?? ''),
                    'link' => $value['link'] ?? '',
                ]);
	    	}
    	}
    	return response()->json([
            'messenge' => 'success'
        ],200);
    }
    public function list()
    {
    	$data = Banner::get();
    	return response()->json([
            'messenge' => 'success',
            'data' => $data
        ],200);
    }

    private function encodeMultilingual($value)
    {
        $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        if (is_array($value)) {
            return json_encode(array_values($value), $jsonFlags);
        }

        $raw = (string) $value;
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return json_encode(array_values($decoded), $jsonFlags);
        }

        return json_encode([
            ['lang_code' => 'vi', 'content' => $raw],
        ], $jsonFlags);
    }
}
