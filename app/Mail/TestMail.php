<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $details;

    public function __construct(array $details = [])
    {
        $this->details = $details;
    }

    public function build()
    {
        return $this
            ->subject($this->details['subject'] ?? 'Laravel Test Mail')
            ->markdown('emails.test')
            ->with('details', $this->details);
    }
}
