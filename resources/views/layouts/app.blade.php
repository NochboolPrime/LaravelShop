<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<header>
    <nav>
        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('catalog.index') }}">Каталог</a>
        <a href="{{ route('blog.index') }}">Блог</a>
        <a href="{{ route('cart.index') }}">Корзина</a>
        @auth
            <a href="{{ route('checkout.index') }}">Оформление</a>
            <a href="/admin">Админка</a>
        @endauth
    </nav>
</header>

<main>
    @if(session('status')) <div class="status">{{ session('status') }}</div> @endif
    @yield('content')
</main>

<footer>© {{ date('Y') }} Laravel Shop</footer>
</body>
</html>
