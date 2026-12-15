@extends('layouts.app')

@section('title', 'Вхід')

@section('content')
    <h1>Вхід</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Електронна пошта</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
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

        <button type="submit">
            Увійти
        </button>
    </form>

    <p>
        Ще не маєш акаунта?
        <a href="{{ route('register') }}">Зареєструватися</a>
    </p>
@endsection
