<?php

// namespace App\Jobs;

// use App\Models\WebUser;
// use App\Mail\DailyDigestMail;
// use Illuminate\Support\Facades\Mail;
// use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Foundation\Bus\Dispatchable;
// use Illuminate\Queue\InteractsWithQueue;
// use Illuminate\Queue\SerializesModels;
// use Illuminate\Support\Facades\Log;


// class SendDailyDigestJob implements ShouldQueue
// {
//     use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

//     protected $user;
//     protected $news;

//     public function __construct(WebUser  $user, $news)
//     {
//         $this->user = $user;
//         $this->news = $news;
//     }

//     public function handle()
//     {
//         try {
//             // ✅ Pass the user
//             $news = app(\App\Services\NewsService::class)->fetchNewsForUser($this->user);

//             Mail::to($this->user->email)
//                 ->send(new DailyDigestMail($this->user, $news));

//             Log::info("Email sent to {$this->user->email}");
//         } catch (\Exception $e) {
//             Log::error("Failed to send email to {$this->user->email}: " . $e->getMessage());
//         }
//     }
// }


namespace App\Jobs;

use App\Models\WebUser;
use App\Mail\DailyDigestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Category\Entities\Category;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Services\NewsService;

class SendDailyDigestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;

    public function __construct(WebUser $user)
    {
        $this->user = $user;
    }

    // public function handle()
    // {
    //     try {
    //         $news = app(NewsService::class)->fetchNewsForUser($this->user);

    //         if (empty($news)) {
    //             Log::info("No news for user {$this->user->email}");
    //             return;
    //         }

    //         Mail::to($this->user->email)
    //             ->send(new DailyDigestMail($this->user, $news));

    //         Log::info("Digest sent to {$this->user->email}");
    //     } catch (\Exception $e) {
    //         Log::error("Failed to send digest to {$this->user->email}: " . $e->getMessage());
    //     }
    // }
    public function handle()
    {
        Log::info("Starting news digest for user {$this->user->email}");

        try {
            $news = app(NewsService::class)->fetchNewsForUser($this->user);

            Log::info("Fetched news for user {$this->user->email}: " . json_encode($news));

            $categoryIds = $this->user->category_ids ?? [];
            $categories = Category::whereIn('id', $categoryIds)->get();

            if (empty(array_filter($news))) {
                Log::info("No actual news found for user {$this->user->email}");

                Mail::to($this->user->email)
                    ->send(new \App\Mail\NoNewsFoundMail($categories));

                return;
            }

            Mail::to($this->user->email)
                ->send(new \App\Mail\DailyDigestMail($this->user, $news));

            Log::info("Digest sent to {$this->user->email}");
        } catch (\Exception $e) {
            Log::error("Failed to send digest to {$this->user->email}: " . $e->getMessage());
        }
    }
}
