<?php

namespace App\Http\Controllers\Api\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\website\AboutHighlight;

class AboutHighlightController extends Controller
{
    public function createOrUpdate(Request $request)
    {
        if ($request->data) {
            AboutHighlight::truncate();
            foreach ($request->data as $index => $value) {
                AboutHighlight::create([
                    'title' => $this->encodeMultilingual($value['title'] ?? ''),
                    'description' => $this->encodeMultilingual($value['description'] ?? ''),
                    'sort' => $index + 1,
                    'status' => $value['status'] ?? 1,
                ]);
            }
        }

        return response()->json(['message' => 'success'], 200);
    }

    public function list()
    {
        $data = AboutHighlight::orderBy('sort')->orderBy('id')->get();

        return response()->json(['message' => 'success', 'data' => $data], 200);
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
