<?php

// namespace App\Services;

// use Modules\RssFeeds\Entities\RssFeed;
// use app\Models\WebUser;
// use Illuminate\Support\Facades\Http;
// use Illuminate\Support\Facades\Log;

// use SimpleXMLElement;

// class NewsService
// {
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



namespace App\Services;

use Modules\RssFeeds\Entities\RssFeed;
use App\Models\WebUser;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Category\Entities\Category;
use Illuminate\Support\Facades\Cache;

$response = Cache::remember("rss_feed_{$feed->id}", now()->addMinutes(2), function () use ($feed) {
    return Http::timeout(2)->get($feed->feed_url);
});





class NewsService
{
    //  this working code also in this code when news not found then email and blank pdf send
    // public function fetchNewsForUser(WebUser $user, int $perFeed = 5): array
    // {
    //     $categoryIds = $user->category_ids ?? [];

    //     if (empty($categoryIds)) {
    //         Log::info("User {$user->email} has no selected categories.");
    //         return [];
    //     }
    //     // $keywords = Category::whereIn('id', $categoryIds)
    //     //     ->pluck('category_name')
    //     //     ->map(fn($name) => strtolower($name))
    //     //     ->toArray();

    //     $keywords = [];

    //     $categories = Category::whereIn('id', $categoryIds)->get();

    //     foreach ($categories as $category) {
    //         // Add category name
    //         $keywords[] = strtolower(trim($category->category_name));

    //         // Add meta keywords (if available)
    //         if (!empty($category->meta_keywords)) {
    //             $metaParts = explode(',', $category->meta_keywords);
    //             foreach ($metaParts as $meta) {
    //                 $keywords[] = strtolower(trim($meta));
    //             }
    //         }
    //     }

    //     $keywords = array_unique($keywords);




    //     $feeds = RssFeed::where('status', 1)
    //         ->orderBy('id', 'desc')
    //         ->get();

    //     $groupedNews = [];

    //     foreach ($feeds as $feed) {
    //         try {
    //             $response = Http::timeout(10)->get($feed->feed_url);
    //             if (!$response->ok()) continue;

    //             libxml_use_internal_errors(true);
    //             $xml = simplexml_load_string($response->body());
    //             if (!$xml || !isset($xml->channel->item)) continue;

    //             $groupedNews[$feed->feed_name] = []; // ensure feed key exists
    //             $count = 0;

    //             foreach ($xml->channel->item as $item) {
    //                 $title = strtolower((string) $item->title);
    //                 $description = strtolower((string) ($item->description ?? ''));
    //                 $itemCategories = [];

    //                 if (isset($item->category)) {
    //                     foreach ($item->category as $cat) {
    //                         $itemCategories[] = strtolower((string) $cat);
    //                     }
    //                 }

    //                 $textToMatch = $title . ' ' . $description . ' ' . implode(' ', $itemCategories);

    //                 foreach ($keywords as $keyword) {
    //                     if (str_contains($textToMatch, $keyword)) {
    //                         $groupedNews[$feed->feed_name][] = [
    //                             'title'   => (string) $item->title,
    //                             'link'    => (string) $item->link,
    //                             'pubDate' => (string) $item->pubDate,
    //                             'category' => implode(', ', $itemCategories) ?: 'N/A',
    //                         ];
    //                         $count++;
    //                         break;
    //                     }
    //                 }

    //                 if ($count >= $perFeed) break;
    //             }
    //         } catch (\Throwable $e) {
    //             Log::error("Failed to parse feed [{$feed->feed_name}]: " . $e->getMessage());
    //         }
    //     }

    //     return $groupedNews;
    // }




    public function fetchNewsForUser(WebUser $user, int $perFeed = 5): array
    {
        $categoryIds = $user->category_ids ?? [];

        if (empty($categoryIds)) {
            Log::info("User {$user->email} has no selected categories.");
            return [];
        }

        $keywords = [];

        $categories = Category::whereIn('id', $categoryIds)->get();

        foreach ($categories as $category) {
            $keywords[] = strtolower(trim($category->category_name));

            if (!empty($category->meta_keywords)) {
                $metaParts = explode(',', $category->meta_keywords);
                foreach ($metaParts as $meta) {
                    $keywords[] = strtolower(trim($meta));
                }
            }
        }

        $keywords = array_unique($keywords);

        $feeds = RssFeed::where('status', 1)
            ->orderBy('id', 'desc')
            ->get();

        $groupedNews = [];

        foreach ($feeds as $feed) {
            try {
                $response = Http::timeout(10)->get($feed->feed_url);
                if (!$response->ok()) continue;

                libxml_use_internal_errors(true);
                $xml = simplexml_load_string($response->body());
                if (!$xml || !isset($xml->channel->item)) continue;

                $groupedNews[$feed->feed_name] = [];
                $count = 0;

                foreach ($xml->channel->item as $item) {
                    $title = strtolower((string) $item->title);
                    $description = strtolower((string) ($item->description ?? ''));
                    $itemCategories = [];

                    if (isset($item->category)) {
                        foreach ($item->category as $cat) {
                            $itemCategories[] = strtolower((string) $cat);
                        }
                    }

                    $textToMatch = $title . ' ' . $description . ' ' . implode(' ', $itemCategories);

                    foreach ($keywords as $keyword) {
                        if (str_contains($textToMatch, $keyword)) {
                            $groupedNews[$feed->feed_name][] = [
                                'title'   => (string) $item->title,
                                'link'    => (string) $item->link,
                                'pubDate' => (string) $item->pubDate,
                                'category' => implode(', ', $itemCategories) ?: 'N/A',
                            ];
                            $count++;
                            break;
                        }
                    }

                    if ($count >= $perFeed) break;
                }

                // Remove feed if it has no matched items
                if (empty($groupedNews[$feed->feed_name])) {
                    unset($groupedNews[$feed->feed_name]);
                }
            } catch (\Throwable $e) {
                Log::error("Failed to parse feed [{$feed->feed_name}]: " . $e->getMessage());
            }
        }

        // ✅ If no news found at all, send notification email (no PDF)
        if (empty($groupedNews)) {
            Mail::to($user->email)->send(new \App\Mail\NoNewsFoundMail($categories));
        }

        return $groupedNews;
    }
}
