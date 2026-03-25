<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CkeditorController extends Controller
{
    public function upload(Request $request)
    {
        if (!$request->hasFile('upload')) {
            return response()->json([
                'error' => [
                    'message' => 'No file uploaded'
                ]
            ], 400);
        }

        $file = $request->file('upload');
        $filename = time() . '_' . $file->getClientOriginalName();

        $file->storeAs('public/ckeditor', $filename);

        return response()->json([
            'url' => asset('storage/ckeditor/' . $filename)
        ]);
    }
}
