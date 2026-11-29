<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestMailClass extends Mailable
{
    use Queueable, SerializesModels;

    public $pdf = 'pdf';
    // public $orderName;
    // public $orderPrice; // any public property defind on your mailable class will automatically be made available to the view 

    protected $orderName;
    protected $orderPrice; // or protected and then use 'with' in content method
     

    /**
     * Create a new message instance.
     */
    public function __construct($service)
    {
        $this->orderName = $service->orderName;
        $this->orderPrice = $service->orderPrice;
        $this->afterCommit(); // send email after database commit
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('from@example.com', 'John Smith'), // or in config mail.php
            replyTo: [ 
                new Address('replayTo@example.com', 'William Doe'), // or in config mail.php
            ],
            subject: 'Test Mail Class',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            // view: 'testviews.email.content',
            html: 'testviews.email.content',
            // text: 'emails.orders.shipped-text',
            with: [ // if protected $orderName; , etc
                'orderName' => $this->orderName, // variables in views {{ $orderPrice }}
                'orderPrice' => $this->orderPrice,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            // Attachment::fromPath(storage_path('/app/public/folder1/example.txt')),

            // Attachment::fromStorageDisk('public','/folder1/example.txt')->as('name.pdf')->withMime('application/pdf'), // if using filesystems 
            Attachment::fromData(fn() => $this->pdf, 'Report.pdf')->withMime('application/pdf'), // this is for pdf generated in memory without writing to disc
        ];
    }
}
