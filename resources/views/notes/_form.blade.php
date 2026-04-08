@csrf

<label for="title">Title</label>
<input
    id="title"
    name="title"
    type="text"
    value="{{ old('title', $note->title ?? '') }}"
    required
    maxlength="255"
>
@error('title')
    <p class="error">{{ $message }}</p>
@enderror

<label for="category">Category</label>
<input
    id="category"
    name="category"
    type="text"
    value="{{ old('category', $note->category ?? 'General') }}"
    required
    maxlength="100"
>
@error('category')
    <p class="error">{{ $message }}</p>
@enderror

<label for="content">Task Details</label>
<textarea
    id="content"
    name="content"
    rows="7"
    required
>{{ old('content', $note->content ?? '') }}</textarea>
@error('content')
    <p class="error">{{ $message }}</p>
@enderror

<label class="checkbox-row" for="is_done">
    <input
        id="is_done"
        name="is_done"
        type="checkbox"
        value="1"
        {{ old('is_done', $note->is_done ?? false) ? 'checked' : '' }}
    >
    Mark as Done
</label>

<button type="submit">{{ $buttonText }}</button>
