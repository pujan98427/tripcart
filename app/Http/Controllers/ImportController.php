<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DOMDocument;

class ImportController extends Controller
{
    public function index()
    {
        $response = file_get_contents('https://wptravelenginedemo.com/travel-monster/wp-json/wp/v2/posts');
        $data = json_decode($response, true);
        foreach ($data as $post) {
            $title = $post['title']['rendered'];
            $slug = Str::slug($title);
            $parsedBlocks = $this->parseEditorJSBlocks($post['content']['rendered']);

            $postData = new Post();
            $postData->title = $title;
            $postData->slug = $slug;
            $postData->user_id = auth()->id();
            $postData->agency_id = userAgency('id');
            $postData->author_id = auth()->id();
            $postData->description = json_encode($parsedBlocks);
            $postData->save();
        }
        return 'success';
    }

    function parseEditorJSBlocks($htmlContent)
    {
        $document = new DOMDocument();
        libxml_use_internal_errors(true); // Suppress warnings due to malformed HTML
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $htmlContent);
        libxml_clear_errors();
        $blocks = [];

        foreach ($document->getElementsByTagName('body')->item(0)->childNodes as $node) {
            if ($node->nodeType === XML_ELEMENT_NODE) {
                switch ($node->nodeName) {
                    case 'h1':
                    case 'h2':
                    case 'h3':
                    case 'h4':
                    case 'h5':
                    case 'h6':
                        $blocks[] = [
                            'type' => 'header',
                            'data' => [
                                'text' => trim($node->textContent),
                                'level' => (int) substr($node->nodeName, 1),
                            ],
                        ];
                        break;
                    case 'p':
                        $blocks[] = [
                            'type' => 'paragraph',
                            'data' => ['text' => trim($node->textContent)],
                        ];
                        break;
                    case 'blockquote':
                        $blocks[] = [
                            'type' => 'quote',
                            'data' => ['text' => trim($node->textContent)],
                        ];
                        break;
                    case 'ul':
                    case 'ol':
                        $items = [];
                        foreach ($node->getElementsByTagName('li') as $li) {
                            $items[] = trim($li->textContent);
                        }
                        $blocks[] = [
                            'type' => 'list',
                            'data' => [
                                'style' => $node->nodeName === 'ul' ? 'unordered' : 'ordered',
                                'items' => $items,
                            ],
                        ];
                        break;
                    case 'pre':
                        $blocks[] = [
                            'type' => 'code',
                            'data' => ['code' => trim($node->textContent)],
                        ];
                        break;
                    case 'table':
                        $rows = [];
                        foreach ($node->getElementsByTagName('tr') as $tr) {
                            $row = [];
                            foreach ($tr->getElementsByTagName('td') as $td) {
                                $row[] = trim($td->textContent);
                            }
                            if (!empty($row)) {
                                $rows[] = $row;
                            }
                        }
                        $blocks[] = [
                            'type' => 'table',
                            'data' => ['content' => $rows],
                        ];
                        break;
                    case 'img':
                        $blocks[] = [
                            'type' => 'image',
                            'data' => ['url' => $node->getAttribute('src')],
                        ];
                        break;
                }
            }
        }

        return ['time' => time(), 'blocks' => $blocks, 'version' => '2.27.0'];
    }
}
