<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem auto; max-width: 720px; padding: 0 1rem; }
        form { display: grid; gap: .6rem; }
        label { font-weight: bold; font-size: .9rem; }
        input, textarea { font: inherit; padding: .5rem; border: 1px solid #999; }
        button { background: #333; color: #fff; border: none; padding: .5rem 1rem; cursor: pointer; font-size: .9rem; }
        button:hover { background: #555; }
        .checkbox-row { display: flex; gap: .5rem; align-items: center; }
        .checkbox-row input { padding: 0; }
        .error { color: #a00; margin: 0; font-size: .85rem; }
        a { color: #333; text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Edit Task</h1>
    <p><a href="{{ route('notes.index') }}">Back to to-do list</a></p>

    <form method="POST" action="{{ route('notes.update', $note) }}">
        @method('PUT')
        @include('notes._form', ['buttonText' => 'Update Task'])
    </form>
</body>
</html>
