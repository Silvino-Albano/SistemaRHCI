<?php

namespace App\Mail;

use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Notification $notification,
        public Employee $employee,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Conselho de Imprensa RH] ' . $this->notification->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notification',
            with: [
                'notification' => $this->notification,
                'employee'     => $this->employee,
                'actionUrl'    => $this->notification->linkUrl() ?? url('http://127.0.0.1:8000/dashboard'),
            ],
        );
    }
}
