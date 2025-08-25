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


// namespace App\Mail;

// use Illuminate\Bus\Queueable;
// use Illuminate\Mail\Mailable;
// use Illuminate\Queue\SerializesModels;
// use Illuminate\Mail\Mailables\Content;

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
//     public function content(): Content
//     {
//         return new Content(
//             view: 'emails.digest',
//             with: [
//                 'user' => $this->user,
//                 'rssItems' => $this->rssItems,
//             ]
//         );
//     }


//     /**
//      * Build the message.
//      */
//     public function build()
//     {
//         return $this->subject('Your Daily Legal News Digest')
//             ->view('emails.digest')
//             ->with([
//                 'newsItems' => $this->rssItems,
//                 'user' => $this->user,
//             ]);
//     }
// }


namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use Modules\Category\Entities\Category;

class DailyDigestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $rssItems;

    public function __construct($user, $rssItems)
    {
        $this->user = $user;
        $this->rssItems = $rssItems;
    }

    // public function build()
    // {
    //     $pdf = PDF::loadView('pdf.digest', [
    //         'newsItems' => collect($this->rssItems) // now chunk() will work
    //     ]);

    //     return $this->subject('Your Daily Legal News Digest')
    //         ->view('emails.digest') // no $newsItems here
    //         ->with([
    //             'user' => $this->user,
    //         ])
    //         ->attachData($pdf->output(), 'daily-digest.pdf');
    // }
    public function build()
    {
        // Fetch categories for this user from DB
        $userCategoryIds = $this->user->category_ids ?? [];
        $categories = Category::whereIn('id', $userCategoryIds)->get();

        // Prepare logo if you want
        // $logo = base64_encode(file_get_contents(public_path('header-logo.png')));

        // Pass rssItems and categories to PDF view
        $pdf = PDF::loadView('pdf.digest', [
            'newsItems' => collect($this->rssItems),
            'categories' => $categories,  // categories from DB
            // 'logo' => $logo,
        ]);

        return $this->subject('Your Daily Legal News Digest')
            ->view('emails.digest')
            ->with([
                'user' => $this->user,
                // 'logo' => $logo,
                'categories' => $categories,  // optionally also pass to email view
            ])
            ->attachData($pdf->output(), 'daily-digest.pdf');
    }
}
