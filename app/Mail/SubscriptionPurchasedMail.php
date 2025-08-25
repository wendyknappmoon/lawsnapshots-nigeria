<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use Modules\Category\Entities\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class SubscriptionPurchasedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $plan;
    public $amount;

    public function __construct($user, $plan, $amount)
    {
        $this->user = $user;
        $this->plan = $plan;
        $this->amount = $amount;
    }

    public function build()
    {
        $logo = base64_encode(file_get_contents(public_path('header logo.png')));
        $userCategoryIds = $this->user->category_ids ?? [];
        $categories = Category::whereIn('id', $userCategoryIds)->get();
        $invoicePdf = Pdf::loadView('pdf.invoice', [
            'user' => $this->user,
            'plan' => $this->plan,
            'invoice_no' => 'INV-' . strtoupper(Str::random(6)),
            'invoice_date' => now()->format('d/m/Y'),
            'due_date' => now()->addDays(7)->format('d/m/Y'),
            'logo'  => $logo,
        ]);

        $receiptPdf = Pdf::loadView('pdf.receipt', [
            'user' => $this->user,
            'plan' => $this->plan,
            'logo'  => $logo,
        ]);

        return $this->subject('Your Subscription Confirmation')
            ->view('emails.subscription-purchased')

            ->attachData($invoicePdf->output(), 'invoice.pdf', [
                'mime' => 'application/pdf',
            ])
            ->attachData($receiptPdf->output(), 'receipt.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
