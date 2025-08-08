<?php

namespace App\Jobs;

use App\Models\WebUser;
use App\Mail\DailyDigestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;


class SendDailyDigestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $news;

    public function __construct(WebUser  $user, $news)
    {
        $this->user = $user;
        $this->news = $news;
    }

    public function handle()
    {
        try {
            $news = app(\App\Services\NewsService::class)->fetchNews();

            Mail::to($this->user->email)
                ->send(new \App\Mail\DailyDigestMail($this->user, $news));

            Log::info("Email sent to {$this->user->email}");
        } catch (\Exception $e) {
            Log::error("Failed to send email to {$this->user->email}: " . $e->getMessage());
        }
    }
}
