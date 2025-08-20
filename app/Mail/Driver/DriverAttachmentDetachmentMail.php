<?php
namespace App\Mail\Driver;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DriverAttachmentDetachmentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData; // Keep it public so the Blade file can use it

    public function __construct($mailData, $subject)
    {
        $this->mailData = $mailData;
        $this->withSubject($subject); // Set subject directly
    }

    public function build()
    {
        return $this->view('emails.driver_attachment_detachment')
                    ->with([
                        'mailData' => $this->mailData, // Pass data to Blade
                    ]);
    }
}