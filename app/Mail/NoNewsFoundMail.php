<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NoNewsFoundMail extends Mailable
{
    use Queueable, SerializesModels;

    public $categories;

    public function __construct($categories)
    {
        $this->categories = $categories;
    }

    public function build()
    {
        return $this->subject('No News Found for Your Selected Categories')
            ->view('emails.no_news_found')
            ->with([
                'categoryNames' => $this->categories->pluck('category_name')->toArray()
            ]);
    }
}
