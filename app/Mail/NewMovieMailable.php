<?php

namespace App\Mail;

use App\Models\Movie;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewMovieMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $movie;

    public function __construct(Movie $movie)
    {
        $this->movie = $movie;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Movie Uploaded: ' . $this->movie->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-movie',
        );
    }
}