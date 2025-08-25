<?php

// namespace App\Console\Commands;

// use Illuminate\Console\Command;
// use App\Services\NewsService;
// use App\Jobs\SendDailyDigestJob;
// use App\Models\WebUser;
// use Log;

// class SendDigestEmails extends Command
// {
/**
 * The name and signature of the console command.
 *
 * @var string
 */
// protected $signature = 'app:send-digest-emails';
// protected $signature = 'digest:send';

/**
 * The console command description.
 *
 * @var string
 */
// protected $description = 'Command description';


/**
 * Execute the console command.
 */
// public function handle()
// {
//     $news = app(NewsService::class)->fetchNews();

//     $users = User::where('is_paid', true)
//         ->where('subscription_active', true)
//         ->get();


//     foreach ($users as $user) {
//         SendDailyDigestJob::dispatch($user);
//     }

//     $this->info('Daily digests dispatched.');
// }

// this send all users email at once
// public function handle()
// {
//     $news = app(NewsService::class)->fetchNews();

//     $users = WebUser::whereHas('subscriptions', function ($q) {
//         $q->where('stripe_payment_status', 'paid')
//             ->whereDate('ends_at', '>=', now());
//     })->get();
//     \Log::info("Found {$users->count()} subscribed users.");

//     foreach ($users as $user) {
//         SendDailyDigestJob::dispatch($user, $news);
//     }

//     $this->info('✅ Daily digests dispatched.');
// }


// public function handle()
// {
//     $users = WebUser::whereHas('subscriptions', function ($q) {
//         $q->where('stripe_payment_status', 'paid')
//             ->whereDate('ends_at', '>=', now());
//     })->get();

//     \Log::info("Found {$users->count()} subscribed users.");

//     foreach ($users as $user) {
//         // 👇 this already filters feeds by the user’s categories
//         $news = app(\App\Services\NewsService::class)->fetchNewsForUser($user);

//         if (count($news)) {
//             SendDailyDigestJob::dispatch($user, $news);
//         }
//     }

//     $this->info('✅ Daily digests dispatched.');
// }
// public function handle()
// {
//     $users = WebUser::whereHas('subscriptions', function ($q) {
//         $q->where('stripe_payment_status', 'paid')
//             ->whereDate('ends_at', '>=', now());
//     })->get();

//     \Log::info("Found {$users->count()} subscribed users.");

//     foreach ($users as $user) {
//         // don’t fetch news here, let the Job handle it
//         SendDailyDigestJob::dispatch($user);
//     }

//     $this->info('✅ Daily digests dispatched.');
// }


namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WebUser;
use App\Jobs\SendDailyDigestJob;
use Illuminate\Support\Facades\Log;

class SendDigestEmails extends Command
{
    protected $signature = 'digest:send';
    protected $description = 'Send daily news digest emails to subscribed users';

    public function handle()
    {
        $users = WebUser::whereHas('subscriptions', function ($q) {
            $q->where('stripe_payment_status', 'paid')
                ->whereDate('ends_at', '>=', now());
        })->get();

        Log::info("Found {$users->count()} subscribed users.");

        foreach ($users as $user) {
            SendDailyDigestJob::dispatch($user);
        }

        $this->info('✅ Daily digests dispatched.');
    }
}
