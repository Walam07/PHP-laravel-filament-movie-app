<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Movie</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        form { max-width: 600px; margin: 0 auto; padding: 2rem; border: 1px solid #ccc; border-radius: 8px; }
        label, input, button { display: block; margin-bottom: 1rem; }
        input[type="text"], input[type="file"] { width: 100%; padding: 0.5rem; }
        button { padding: 0.75rem 1.5rem; background-color: #007bff; color: white; border: none; cursor: pointer; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
    </style>
</head>
<body>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="title">Movie Title:</label>
            <input type="text" name="title" id="title" required>
        </div>
        <div>
            <label for="poster">Movie Poster:</label>
            <input type="file" name="poster" id="poster" required>
        </div>
        <button type="submit">Upload Movie</button>
    </form>
</body>
</html>