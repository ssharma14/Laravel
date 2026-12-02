<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $topic;
    public $messageLines;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($validatedData)
    {
        $this->name = $validatedData['name'];
        $this->email = $validatedData['email'];
        $this->topic = $validatedData['subject'] ?? null;
        $this->subject('Website contact: '.($this->topic ?: 'New message'));
        $this->messageLines = explode("\n", $validatedData['message']);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // Send from our own address (Gmail rejects/spam-flags mail "from" other
        // domains) and reply to the visitor instead.
        return $this->replyTo($this->email, $this->name)
            ->view('mail-template');
    }
}
