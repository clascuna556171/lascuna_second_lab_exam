<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem auto; max-width: 820px; padding: 0 1rem; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .filters { display: flex; gap: .5rem; margin-bottom: 1rem; }
        .chip { border: 1px solid #999; padding: .3rem .6rem; color: #333; background: #fff; cursor: pointer; }
        .chip.active { background: #333; border-color: #333; color: #fff; }
        .message { background: #f0f0f0; border: 1px solid #ccc; padding: .6rem .8rem; margin-bottom: 1rem; }
        .card { border: 1px solid #999; padding: .8rem; margin-bottom: .6rem; }
        .card h2 { margin: 0 0 .4rem; font-size: 1rem; }
        .card p { margin: 0 0 .6rem; font-size: .9rem; white-space: pre-wrap; }
        .meta { display: flex; gap: .5rem; align-items: center; margin-bottom: .5rem; font-size: .85rem; }
        .badge { border: 1px solid #999; padding: .2rem .4rem; }
        .actions { display: flex; gap: .5rem; align-items: center; font-size: .9rem; }
        a { color: #5470c3; text-decoration: none; cursor: pointer; }
        a:hover { text-decoration: underline; }
        button { background: none; border: none; color: #333; cursor: pointer; text-decoration: underline; }
        button:hover { color: #666; }
    </style>
</head>
<body>
    <div class="topbar">
        <h1>To-Do List with Categories</h1>
        <a href="{{ route('notes.create') }}">+ New Task</a>
    </div>

    <div class="filters">
        <a class="chip {{ $status === 'all' ? 'active' : '' }}" href="{{ route('notes.index', ['status' => 'all']) }}">All</a>
        <a class="chip {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('notes.index', ['status' => 'pending']) }}">Pending</a>
        <a class="chip {{ $status === 'done' ? 'active' : '' }}" href="{{ route('notes.index', ['status' => 'done']) }}">Done</a>
    </div>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @forelse ($notes as $note)
        <div class="card">
            <h2>{{ $note->title }}</h2>
            <div class="meta">
                <span class="badge">{{ $note->category }}</span>
                <span class="badge">{{ $note->is_done ? 'Done' : 'Pending' }}</span>
            </div>
            <p>{{ $note->content }}</p>
            <div class="actions">
                <a href="{{ route('notes.edit', $note) }}">Edit</a>
                <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Delete this task?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p>No tasks found for this filter. Click "New Task" to create one.</p>
    @endforelse
</body>
</html>
