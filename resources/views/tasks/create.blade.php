
@extends('layouts.app')

@section('title', 'Нове завдання')

@section('content')
    <h1>Нове завдання</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        @include('tasks._form', [
            'task' => null,
            'submitLabel' => 'Створити завдання',
        ])
    </form>
@endsection
