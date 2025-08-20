<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Master\MailTemplate;
use App\Models\User;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $mail_template;
    protected $attachmentPath;
    protected $pdf_filename;

    public function __construct($mail_template, $attachmentPath = null, $pdf_filename = 'Contact_sign')
    {
        $this->mail_template = $mail_template;
        $this->attachmentPath = $attachmentPath;
        $this->pdf_filename = $pdf_filename;
    }

    public function build()
    {
        $email = $this->view('email.mails.welcomeMail', ['mail_template' => $this->mail_template]);

        if (!empty($this->attachmentPath) && file_exists($this->attachmentPath)) {
            $email->attach($this->attachmentPath, [
                'as' => $this->pdf_filename . '.pdf',
                'mime' => 'application/pdf',
            ]);
        }
        return $email;
    }
}