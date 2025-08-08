<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use App\Mail\DailyDigestMail;
use App\Models\WebUser;
use App\Jobs\SendDailyDigestJob;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DailyDigestMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_is_sent()
    {
        Mail::fake();

        $user = \App\Models\WebUser::first(); // or use factory if needed
        $news = [
            [
                'source' => 'Example Source',
                'title' => 'Example Title',
                'link' => 'https://example.com/news',
                'pubDate' => now()->toDateString(),
            ],
        ];

        dispatch(new \App\Jobs\SendDailyDigestJob($user, $news));

        Mail::assertSent(\App\Mail\DailyDigestMail::class);
    }
}
