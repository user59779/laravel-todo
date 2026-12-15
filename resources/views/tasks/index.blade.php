@extends('layouts.app')

@section('title', 'Мої завдання')

@section('content')
    <div class="page-header">
        <h1>Мої завдання</h1>

        <a href="{{ route('tasks.create') }}">
            + Додати завдання
        </a>
    </div>

    <form action="{{ route('tasks.index') }}" method="GET" class="filters">
        <div class="filter-group">
            <label for="search">Пошук</label>

            <input
                type="search"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Назва або опис завдання..."
            >
        </div>

        <div class="filter-group">
            <label for="status">Статус</label>

            <select id="status" name="status">
                <option value="">Усі завдання</option>

                <option
                    value="active"
                    @selected(request('status') === 'active')
                >
                    Активні
                </option>

                <option
                    value="completed"
                    @selected(request('status') === 'completed')
                >
                    Виконані
                </option>
            </select>
        </div>

        <div class="filter-group">
            <label for="sort">Сортування</label>

            <select id="sort" name="sort">
                <option value="newest" @selected($sort === 'newest')>
                    Спочатку нові
                </option>

                <option value="oldest" @selected($sort === 'oldest')>
                    Спочатку старі
                </option>

                <option value="title_asc" @selected($sort === 'title_asc')>
                    За назвою (А–Я)
                </option>

                <option value="title_desc" @selected($sort === 'title_desc')>
                    За назвою (Я–А)
                </option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit">
                Застосувати
            </button>

            <a href="{{ route('tasks.index') }}">
                Скинути
            </a>
        </div>
    </form>

    <div class="tasks-list">
        @forelse ($tasks as $task)
            <article class="task-card">
                <div class="task-content">
                    <h2>{{ $task->title }}</h2>

                    @if ($task->description)
                        <p>{{ $task->description }}</p>
                    @endif

                    <p class="task-status">
                        Статус:

                        @if ($task->is_completed)
                            <span class="status-completed">
                                Виконано
                            </span>
                        @else
                            <span class="status-active">
                                Активне
                            </span>
                        @endif
                    </p>
                </div>

                <div class="task-actions">
                    <a href="{{ route('tasks.edit', $task) }}">
                        Редагувати
                    </a>

                    <form
                        action="{{ route('tasks.destroy', $task) }}"
                        method="POST"
                        onsubmit="return confirm('Видалити це завдання?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Видалити
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <p>Завдань не знайдено.</p>

                <a href="{{ route('tasks.index') }}">
                    Скинути фільтри
                </a>
            </div>
        @endforelse
    </div>

    <div class="pagination">
        {{ $tasks->links() }}
    </div>
@endsection
