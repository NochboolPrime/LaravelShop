@extends('layouts.app')

@section('content')
<h1>Главная</h1>

<section>
    <h2>Новинки</h2>
    {{-- Выведи продукты с is_new --}}
</section>

<section>
    <h2>Лидеры продаж</h2>
    {{-- Выведи продукты с is_bestseller --}}
</section>

<section>
    <h2>Распродажа</h2>
    {{-- Выведи продукты с is_sale --}}
</section>
@endsection
