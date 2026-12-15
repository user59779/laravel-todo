
<div class="form-group">
    <label for="title">Назва завдання</label>

    <input
        type="text"
        id="title"
        name="title"
        value="{{ old('title', $task?->title) }}"
        maxlength="150"
        required
    >

    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="description">Опис</label>

    <textarea
        id="description"
        name="description"
        rows="5"
    >{{ old('description', $task?->description) }}</textarea>

    @error('description')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

@if ($task)
    <div class="form-group">
        <label>
            <input
                type="checkbox"
                name="is_completed"
                value="1"
                @checked(old('is_completed', $task->is_completed))
            >

            Завдання виконано
        </label>
    </div>
@endif

<button type="submit">
    {{ $submitLabel }}
</button>

<a href="{{ route('tasks.index') }}">
    Скасувати
</a>
