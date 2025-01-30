<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function index()
    {
        $response = file_get_contents('https://wptravelenginedemo.com/travel-monster/wp-json/wp/v2/posts');
        $data = json_decode($response, true);
        foreach ($data as &$post) {
            $post['content']['block'] = json_encode([
                'time' => now()->timestamp,
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'data' => [
                            'text' => $post['content']['rendered']
                        ]
                    ]
                ],
                'version' => '2.22.2'
            ]);
        }
        dd($post);
        dd($data[0]['content']['rendered']);
    }
}
