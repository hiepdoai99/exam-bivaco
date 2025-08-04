<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Str;

class ExportPageController extends Controller
{
    public function export(Request $request)
    {
        $url = $request->query('search');

        if (!$url) {
            return view('exports.index', ['data' => null]);
        }

        try {
            $client = new Client();
            $response = $client->get($url);
            $html = (string) $response->getBody();

            $crawler = new Crawler($html);

            // Tiêu đề
            $title = $crawler->filter('title')->first()->text('');

            // Nội dung chính
            $contentNode = $crawler->filter('article, .content, #main, .main-content')->first();
            $contentHtml = $contentNode ? $contentNode->html() : '<p>Không tìm thấy nội dung phù hợp.</p>';

            // Lấy domain gốc để xử lý ảnh tương đối
            $baseUrl = parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST);
            $contentHtml = $this->makeImageSrcAbsolute($contentHtml, $baseUrl);

            // Ảnh đầu tiên
            $contentCrawler = new Crawler($contentHtml);
            $image = $contentCrawler->filter('img')->count()
                ? $contentCrawler->filter('img')->first()->attr('src')
                : null;

            $data = [
                'title'   => $title,
                'content' => $contentHtml,
                'image'   => $image,
                'url'     => $url,
            ];

            return view('exports.index', compact('data'));
        } catch (\Exception $e) {
            return view('exports.index', ['data' => null, 'error' => 'Lỗi khi tải URL: ' . $e->getMessage()]);
        }
    }

    private function makeImageSrcAbsolute($html, $baseUrl)
    {
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $imgs = $dom->getElementsByTagName('img');
        foreach ($imgs as $img) {
            $src = $img->getAttribute('src');
            if (!Str::startsWith($src, ['http://', 'https://'])) {
                $absolute = rtrim($baseUrl, '/') . '/' . ltrim($src, '/');
                $img->setAttribute('src', $absolute);
            }
        }

        return $dom->saveHTML($dom->documentElement);
    }
}
