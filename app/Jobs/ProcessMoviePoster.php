<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager; // For Intervention Image v3
use Intervention\Image\Drivers\Gd\Driver; // Assuming you installed the GD driver

class ProcessMoviePoster implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $posterPath;

    public function __construct($posterPath)
    {
        $this->posterPath = $posterPath;
    }

    public function handle()
    {
        // Create an image manager instance.
        $manager = new ImageManager(new Driver());

        // Get the full path to the image.
        $fullPath = storage_path('app/' . $this->posterPath);

        // Check if the file exists before processing.
        if (!Storage::exists($this->posterPath)) {
            return; // Exit if the file is not found.
        }

        $image = $manager->read($fullPath);

        // Generate a small thumbnail (e.g., 200px wide).
        $image->scale(width: 200);
        $smallPath = str_replace('posters/', 'posters/thumbnails/', $this->posterPath);
        Storage::disk('local')->put($smallPath, $image->encode());

        // Generate a medium thumbnail (e.g., 600px wide).
        $image->scale(width: 600);
        $mediumPath = str_replace('posters/', 'posters/medium/', $this->posterPath);
        Storage::disk('local')->put($mediumPath, $image->encode());
    }
}