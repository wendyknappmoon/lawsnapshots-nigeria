<?php

// namespace App\Mail;

// use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Mail\Mailable;
// use Illuminate\Mail\Mailables\Content;
// use Illuminate\Mail\Mailables\Envelope;
// use Illuminate\Queue\SerializesModels;
// use App\Mail\DigestEmail;

// class DailyDigestMail extends Mailable
// {
//     use Queueable, SerializesModels;
//     public $user;
//     public $rssItems;

//     /**
//      * Create a new message instance.
//      */

//     public function __construct($user, $rssItems)
//     {
//         $this->user = $user;
//         $this->rssItems = $rssItems;
//     }


//     /**
//      * Get the message envelope.
//      */
//     public function envelope(): Envelope
//     {
//         return new Envelope(
//             subject: 'Daily Digest Mail',
//         );
//     }

//     /**
//      * Get the message content definition.
//      */
//     public function content(): Content
//     {
//         return new Content(
//             markdown: 'emails.digest',
//         );
//     }

//     /**
//      * Get the attachments for the message.
//      *
//      * @return array<int, \Illuminate\Mail\Mailables\Attachment>
//      */
//     public function attachments(): array
//     {
//         return [];
//     }
//     public function build()
//     {
//         return $this->subject('Your Daily Legal News Digest')
//             ->view('emails.digest');
//     }
// }


namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;

class DailyDigestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $rssItems;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $rssItems)
    {
        $this->user = $user;
        $this->rssItems = $rssItems;
    }
    public function content(): Content
    {
        return new Content(
            view: 'emails.digest',
            with: [
                'user' => $this->user,
                'rssItems' => $this->rssItems,
            ]
        );
    }


    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Daily Legal News Digest')
            ->view('emails.digest')
            ->with([
                'newsItems' => $this->rssItems,
                'user' => $this->user,
            ]);
    }
}
