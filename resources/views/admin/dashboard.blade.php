@extends('layouts.admin')

@section('admin')
<h1>Сводка</h1>
<ul>
    <li>Товаров: {{ $stats['products'] }}</li>
    <li>Заказов: {{ $stats['orders'] }}</li>
    <li>Пользователей: {{ $stats['users'] }}</li>
</ul>
@endsection
