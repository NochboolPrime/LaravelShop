@extends('layouts.admin')

@section('admin')
<h1>Пользователь #{{ $user->id }}</h1>
<p>Имя: {{ $user->name }}</p>
<p>Email: {{ $user->email }}</p>
<p>Админ: {{ $user->is_admin ? 'Да' : 'Нет' }}</p>

<h2>Профиль</h2>
@if($user->profile)
    <p>Телефон: {{ $user->profile->phone }}</p>
    <p>Адрес: {{ $user->profile->address }}</p>
    <p>Город: {{ $user->profile->city }}</p>
    <p>Страна: {{ $user->profile->country }}</p>
@else
    <p>Профиль не заполнен.</p>
@endif

<h2>Заказы</h2>
@if($user->orders->count())
    <ul>
        @foreach($user->orders as $o)
            <li>#{{ $o->id }} — {{ $o->status }} — {{ $o->total }}</li>
        @endforeach
    </ul>
@else
    <p>Заказов нет.</p>
@endif

<form method="post" action="{{ route('admin.users.destroy', $user) }}">
    @csrf @method('DELETE')
    <button type="submit">Удалить пользователя</button>
</form>
@endsection
