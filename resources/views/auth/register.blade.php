@extends('layouts.app')

@section('content')
<h1>Регистрация</h1>
<form method="post" action="{{ route('register.post') }}">
    @csrf
    <label>Имя
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')<div class="error">{{ $message }}</div>@enderror
    </label>
    <label>Email
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email')<div class="error">{{ $message }}</div>@enderror
    </label>
    <label>Пароль
        <input type="password" name="password">
        @error('password')<div class="error">{{ $message }}</div>@enderror
    </label>
    <label>Подтверждение пароля
        <input type="password" name="password_confirmation">
    </label>
    <button type="submit">Зарегистрироваться</button>
</form>
<p>Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
@endsection
