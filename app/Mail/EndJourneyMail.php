<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EndJourneyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user_name;
    public $pdf_path;

    public function __construct($user_name, $pdf_path)
    {
        $this->user_name = $user_name;
        $this->pdf_path = $pdf_path;
    }

    public function build()
    {
        return $this->view('emails.end_journey')
                    ->subject('Journey Invoice')
                    ->attach($this->pdf_path, [
                        'as' => 'Invoice.pdf',
                        'mime' => 'application/pdf',
                    ]);
    }
}