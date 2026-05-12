<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendPassword extends Mailable implements ShouldQueue
{

    use Queueable, SerializesModels;

    private $loginId;
    private $email;
    private $password;

    public function __construct($loginId, $email, $password)
    {
        $this->loginId = $loginId;
        $this->email = $email;
        $this->password= $password;
    }

    public function build()
    {
        return $this->from(config('gyozai.email.system_from_email'))
            ->to($this->email)
            ->subject(config('gyozai.email.send_password_subject'))
            ->text('mail.password', [
                'loginId' => $this->loginId,
                'password' => $this->password
            ]);
    }

}
