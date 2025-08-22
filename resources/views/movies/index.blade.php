<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie App</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        .movie-card { border: 1px solid #ccc; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; }
        .movie-card img { max-width: 100%; height: auto; display: block; margin-bottom: 0.5rem; }
        ul { list-style: none; padding: 0; }
        li { display: inline-block; background: #eee; padding: 0.25rem 0.5rem; border-radius: 4px; margin-right: 0.5rem; }
    </style>
</head>
<body>
    <h1>All Movies</h1>
    
    @foreach ($movies as $movie)
        <div class="movie-card">
            <h2>{{ $movie->title }}</h2>
            @if ($movie->poster_path)
                {{-- This displays the original poster --}}
                <img src="{{ asset('storage/' . $movie->poster_path) }}" alt="{{ $movie->title }} Poster">
            @else
                <p>No poster available</p>
            @endif
            
            @if ($movie->actors->isNotEmpty())
                <p><strong>Actors:</strong></p>
                <ul>
                    @foreach ($movie->actors as $actor)
                        <li>{{ $actor->name }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach
</body>
</html>