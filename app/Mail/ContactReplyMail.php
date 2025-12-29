<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $replyMessage;
    public $userName;
    public $subjectLine;

    public function __construct($replyMessage, $userName, $subjectLine)
    {
        $this->replyMessage = $replyMessage;
        $this->userName = $userName;
        $this->subjectLine = $subjectLine;
    }

    public function build()
    {
        return $this->subject('Reply to your message')
                    ->view('emails.reply')
                    ->with([
                        'replyMessage' => $this->replyMessage,
                        'userName' => $this->userName,
                        'subject' => $this->subjectLine,
                    ]);
    }
}
