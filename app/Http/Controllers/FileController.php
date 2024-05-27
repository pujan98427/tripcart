<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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


//        $fileStorePath = public_path('storage' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . "editorjs");
//        $file->storeAs($fileStorePath, $fileNameToStore);
//        $imagePreviewPath =  public_path('storage' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . "editorjs". DIRECTORY_SEPARATOR. $fileNameToStore);

        $res = [
            'success' => 1,
            'file'    => (object)[
                'url' => asset($imagePreviewPath),
            ]
        ];

        return response()->json($res);
    }

    public function delete(Request $request)
    {
        $imageUrl = explode("/", $request["imageUrl"]);
        $imageName = $imageUrl[(count($imageUrl) -1)];
        Storage::delete("public/images/editorjs/".$imageName);

        return response()->json("file deleted successfully");
    }
}
