<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DriverAgreementMail extends Mailable
{
    use Queueable, SerializesModels;

    public $driverName;
    public $app_name;
    public $attachment;
    public $contract_signed_url;

    public function __construct($driverName, $app_name, $attachment, $contract_signed_url)
    {
        $this->driverName = $driverName;
        $this->app_name = $app_name;
        $this->attachment = $attachment;
        $this->contract_signed_url = $contract_signed_url;
    }

    public function build()
    {
        return $this->view('emails.driver_agreement_sign')
                    ->with([
                        'driverName' => $this->driverName,
                        'app_name' => $this->app_name,
                        'contract_signed_url' => $this->contract_signed_url,
                    ])
                    ->attach($this->attachment, [
                        'as' => 'Driver_Contract.pdf',
                        'mime' => 'application/pdf',
                    ]);
    }
}