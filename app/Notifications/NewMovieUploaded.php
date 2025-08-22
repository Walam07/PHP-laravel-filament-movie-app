<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Movie;

class NewMovieUploaded extends Notification
{
    use Queueable;

    protected $movie;

    public function __construct(Movie $movie)
    {
        $this->movie = $movie;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Movie Uploaded: ' . $this->movie->title)
                    ->line('A new movie has been uploaded to the app.')
                    ->line('Title: ' . $this->movie->title)
                    ->line('Path: ' . $this->movie->poster_path)
                    ->action('View Movie', url('/movies'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}