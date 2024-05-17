<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $file = $request->file('image');
        $filenameWithExt = $file->getClientOriginalName();
        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
        $fileExt = $file->getClientOriginalExtension();
        $fileNameToStore = $filename . '_' . time() . '.' . $fileExt;


        $fileStorePath = $file->storeAs('public/images/editorjs', $fileNameToStore);
        $imagePreviewPath = 'storage/images/editorjs/' . $fileNameToStore;

        $res = [
            'success' => 1,
            'file'    => (object)[
                'url' => asset($imagePreviewPath),
            ]
        ];

        return response()->json($res);
    }
}
