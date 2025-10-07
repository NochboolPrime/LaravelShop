@extends('layouts.app')

@section('content')
<div class="admin-layout">
    <aside>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Сводка</a></li>
            <li><a href="{{ route('admin.categories.index') }}">Категории</a></li>
            <li><a href="{{ route('admin.brands.index') }}">Бренды</a></li>
            <li><a href="{{ route('admin.products.index') }}">Товары</a></li>
            <li><a href="{{ route('admin.orders.index') }}">Заказы</a></li>
            <li><a href="{{ route('admin.users.index') }}">Пользователи</a></li>
            <li><a href="{{ route('admin.pages.index') }}">Страницы</a></li>
            <li><a href="{{ route('admin.blog.index') }}">Блог</a></li>
        </ul>
    </aside>
    <section>
        @yield('admin')
    </section>
</div>
@endsection
