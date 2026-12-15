@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
    <h1>Реєстрація</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Ім'я</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
            >

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Електронна пошта</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>

            <input
                type="password"
                id="password"
                name="password"
                required
            >

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                Підтвердження пароля
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
            >
        </div>

        <button type="submit">
            Зареєструватися
        </button>
    </form>

    <p>
        Вже маєш акаунт?
        <a href="{{ route('login') }}">Увійти</a>
    </p>
@endsection
