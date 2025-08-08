<?php

namespace App\Services;

use Modules\RssFeeds\Entities\RssFeed;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;

class NewsService
{
    // public function fetchNews()
    // {
    //     $feeds = RssFeed::where('status', 1)->get();
    //     $news = [];

    //     foreach ($feeds as $feed) {
    //         try {
    //             $response = Http::get($feed->feed_url);

    //             if ($response->ok()) {
    //                 $xml = new SimpleXMLElement($response->body());
    //                 foreach ($xml->channel->item as $item) {
    //                     $news[] = [
    //                         'source' => $feed->feed_name,
    //                         'title' => (string) $item->title,
    //                         'link' => (string) $item->link,
    //                         'pubDate' => (string) $item->pubDate,
    //                     ];
    //                 }
    //             }
    //         } catch (\Exception $e) {
    //             Log::error("RSS Fetch Error for {$feed->feed_name}: " . $e->getMessage());
    //         }
    //     }

    //     return $news;
    // }
    // public function fetchNews()
    // {
    //     $feeds = RssFeed::where('status', 1)->get();
    //     $news = [];

    // foreach ($feeds as $feed) {
    //     try {
    //         $response = Http::get($feed->feed_url);

    //         if ($response->ok()) {
    //             libxml_use_internal_errors(true); // prevent crashing on invalid XML
    //             $xml = simplexml_load_string($response->body());

    //             if ($xml === false) {
    //                 Log::error("RSS Fetch Error for {$feed->feed_name}: Invalid XML response");
    //                 continue;
    //             }

    //             foreach ($xml->channel->item as $item) {
    //                 $news[] = [
    //                     'source' => $feed->feed_name,
    //                     'title' => (string) $item->title,
    //                     'link' => (string) $item->link,
    //                     'pubDate' => (string) $item->pubDate,
    //                 ];
    //             }
    //         }
    //     } catch (\Exception $e) {
    //         Log::error("RSS Fetch Error for {$feed->feed_name}: " . $e->getMessage());
    //     }
    // }


    //     return $news;
    // }

    protected $feeds = [
        'BusinessDay' => 'https://businessday.ng/feed/',
        'ThisDay' => 'https://www.thisdaylive.com/index.php/feed/',
        'Punch' => 'https://punchng.com/feed/',
        'PremiumTimes' => 'https://www.premiumtimesng.com/feed',
        // 'TheNation' => 'https://thenationonlineng.net/feed/',
    ];

    public function fetchNews()
    {
        $news = [];

        foreach ($this->feeds as $source => $url) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                ])->get($url);

                if ($response->ok()) {
                    libxml_use_internal_errors(true);
                    $xml = simplexml_load_string($response->body());

                    if ($xml === false) {
                        Log::error("RSS Fetch Error for {$source}: Invalid XML response");
                        continue;
                    }

                    foreach ($xml->channel->item as $item) {
                        $news[] = [
                            'source' => $source,
                            'title' => (string) $item->title,
                            'link' => (string) $item->link,
                            'pubDate' => (string) $item->pubDate,
                        ];
                    }
                    Log::info("Fetched " . count($news) . " items from {$source}");
                }
            } catch (\Exception $e) {
                Log::error("RSS Fetch Error for {$source}: " . $e->getMessage());
            }
        }

        return $news;
    }
}
