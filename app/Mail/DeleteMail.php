<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeleteMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $name;
    public function __construct($name)
    {
        $this->name = $name;
    }

    public function build()
    {
        $name = $this->name;
        return $this->view('email.mails.deleteMail')->with(['name' => $this->name]);
    }
}