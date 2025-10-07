@extends('layouts.app')

@section('content')
<h1>Вход</h1>
<form method="post" action="{{ route('login.post') }}">
    @csrf
    <label>Email
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email')<div class="error">{{ $message }}</div>@enderror
    </label>
    <label>Пароль
        <input type="password" name="password">
        @error('password')<div class="error">{{ $message }}</div>@enderror
    </label>
    <label><input type="checkbox" name="remember" value="1"> Запомнить меня</label>
    <button type="submit">Войти</button>
</form>
<p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрируйтесь</a></p>
@endsection
