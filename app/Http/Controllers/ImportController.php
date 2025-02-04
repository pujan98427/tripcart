<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DOMDocument;

class ImportController extends Controller
{
    public function importPosts(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);
        try {
            $url = $request->url;
            $agencyId = userAgency('id');
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            if ($data) {
                foreach ($data as $post) {
                    $title = $post['title']['rendered'];
                    $slug = Str::slug($title);
                    $parsedBlocks = $this->parseEditorJSBlocks($post['content']['rendered']);

                    if (Post::where('agency_id', $agencyId)->where('slug', $slug)->exists()) {
                        continue;
                    }
                    $postData = new Post();
                    $postData->title = $title;
                    $postData->slug = $slug;
                    $postData->user_id = auth()->id();
                    $postData->agency_id = userAgency('id');
                    $postData->author_id = auth()->id();
                    $postData->description = json_encode($parsedBlocks);
                    $postData->save();
                }
            }
            return ApiResponse::success([], 'Success');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    private function parseList($ulElement)
    {
        $items = [];

        foreach ($ulElement->childNodes as $node) {
            if ($node->nodeName === 'li') {

                $content = '';
                $subItems = [];

                foreach ($node->childNodes as $child) {
                    if ($child->nodeName === 'ol' || $child->nodeName === 'ul') {
                        // Recursively process nested <ul>
                        $subItems = $this->parseList($child);
                    } elseif ($child->nodeType === XML_TEXT_NODE) {
                        // Extract text content (trim to remove whitespace)
                        $content .= trim($child->nodeValue);
                    }
                }

                if (!empty($content)) {
                    $items[] = [
                        'content' => $content,
                        'items' => $subItems
                    ];
                }
            }
        }
        return $items;
    }

    private function parseEditorJSBlocks($htmlContent)
    {
        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $htmlContent);
        libxml_clear_errors();

        $body = $document->getElementsByTagName('body')->item(0);
        if (!$body) {
            return ['time' => time(), 'blocks' => [], 'version' => '2.27.0'];
        }

        $blocks = $this->parseNodes($body->childNodes);

        return ['time' => time(), 'blocks' => $blocks, 'version' => '2.27.0'];
    }

    private function parseNodes($nodes)
    {
        $blocks = [];

        foreach ($nodes as $node) {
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
                        $parsedList = $this->parseList($node);
                        $blocks[] = [
                            'type' => 'list',
                            'data' => [
                                'style' => $node->nodeName === 'ul' ? 'unordered' : 'ordered',
                                'items' => $parsedList,
                            ],
                        ];
                        break;
                    case 'pre':
                        $blocks[] = [
                            'type' => 'RawTool',
                            'data' => ['html' => trim($node->textContent)],
                        ];
                        break;
                    case 'table':
                        $rows = [];
                        foreach ($node->getElementsByTagName('tr') as $tr) {
                            $row = [];
                            foreach ($tr->getElementsByTagName('th') as $th) {
                                $row[] = trim($th->textContent);
                            }
                            foreach ($tr->getElementsByTagName('td') as $td) {
                                $row[] = trim($td->textContent);
                            }
                            if (!empty($row)) {
                                $rows[] = $row;
                            }
                        }
                        if (!empty($rows)) {
                            $blocks[] = [
                                'type' => 'table',
                                'data' => ['content' => $rows],
                            ];
                        }
                        break;
                    case 'img':
                        $blocks[] = [
                            'type' => 'image',
                            'data' => [
                                // 'url' => $this->get_image_url($node->getAttribute('src')), save image to storage
                                'url' => asset("/images/imagePlaceholder.svg"),
                                'caption' => $node->getAttribute('alt'),
                                'withBorder' => false,
                                'withBackground' => false,
                                'stretched' => false,
                                'width' => $node->getAttribute('width') ?: '100%',
                                'height' => $node->getAttribute('height') ?: 'auto',
                            ],
                        ];
                        break;
                    default:
                        // Recursively process child nodes
                        $blocks = array_merge($blocks, $this->parseNodes($node->childNodes));
                }
            }
        }
        return $blocks;
    }

    // private function get_image_url($url)
    // {
    //     $imageContent = file_get_contents($url);
    //     $imageName = basename($url);
    //     $path = storage_path('app/public/images/' . $imageName);
    //     file_put_contents($path, $imageContent);

    //     $gallery = new \App\Models\Gallery();
    //     $gallery->path = 'images/' . $imageName;
    //     $gallery->save();

    //     return $gallery->path;
    // }
}
