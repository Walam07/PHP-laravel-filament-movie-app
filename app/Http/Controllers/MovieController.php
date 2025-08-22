<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessMoviePoster;
use App\Models\Movie;
use App\Models\User;
use App\Mail\NewMovieMailable; // Use the Mailable class
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // Use the Mail facade
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MovieController extends Controller
{
    /**
     * Display a listing of the movies.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('movies.index', ['movies' => $movies]);
    }

    /**
     * Show the form for creating a new movie.
     */
    public function create()
    {
        return view('movies.create');
    }

    /**
     * Store a newly created movie in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming request.
        $request->validate([
            'title' => 'required|string|max:255',
            'poster' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Store the original poster image.
        $posterPath = $request->file('poster')->store('posters');

        // 3. Dispatch the job to process the image in the background.
        dispatch(new ProcessMoviePoster($posterPath));

        // 4. Create the movie record in the database.
        $movie = Movie::create([
            'title' => $request->title,
            'poster_path' => $posterPath,
        ]);

        // 5. Send an email to the admin user using a Mailable class.
        $admin = User::find(2); // Find the admin user
        if ($admin) {
            Mail::to($admin->email)->send(new NewMovieMailable($movie));
        }

        // 6. Redirect with a success message.
        return redirect()->route('movies.create')->with('success', 'Movie uploaded successfully! Thumbnails will be created shortly.');
    }
}