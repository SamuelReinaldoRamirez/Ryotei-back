<?php

namespace App\Mail\CronJob;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DocumentExpiryWarning extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $documents;
    public function __construct($user, $documents)
    {
        $this->user = $user;
        $this->documents = $documents;
    }   
    public function build()
    {
        return $this->view('email.cron-job.documentExpiryWarning')
                    ->with([
                        'user' => $this->user,
                        'documents' => $this->documents
                    ]) // Blade view for email // Blade view for email
                    ->subject('Expiry Documents Warning');
    }
}