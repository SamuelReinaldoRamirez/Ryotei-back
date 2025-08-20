<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendTestMail extends Mailable
{
    use Queueable, SerializesModels;
    public $description;
    public $mail_header;
    public $mail_footer;
    public function __construct($description, $mail_header, $mail_footer)
    {
        $this->description = $description;
        $this->mail_header = $mail_header;
        $this->mail_footer = $mail_footer;
    }   
    public function build()
    {
        return $this->view('email.mails.adminTestMail') ->subject('Test Email');
    }
}