
@extends('layouts.app')

@section('title', 'Редагування завдання')

@section('content')
    <h1>Редагування завдання</h1>

    <form
        action="{{ route('tasks.update', $task) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        @include('tasks._form', [
            'task' => $task,
            'submitLabel' => 'Зберегти зміни',
        ])
    </form>
@endsection
