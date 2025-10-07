@extends('layouts.app')

@section('content')
<div class="container">
    <aside>
        <h3>Категории</h3>
        <ul>
            @foreach($categoriesTree as $cat)
                <li>
                    <a href="{{ route('catalog.category', $cat->slug) }}">{{ $cat->name }}</a>
                    @if($cat->children->count())
                        <ul>
                            @foreach($cat->children as $child)
                                <li><a href="{{ route('catalog.category', $child->slug) }}">{{ $child->name }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>

        <h3>Популярные бренды</h3>
        <ul>
            @foreach($popularBrands as $brand)
                <li><a href="{{ route('catalog.brand', $brand->slug) }}">{{ $brand->name }}</a></li>
            @endforeach
        </ul>

        <h3>Фильтры</h3>
        <form method="get" action="{{ route('catalog.index') }}">
            <input type="number" name="min_price" placeholder="Мин. цена" value="{{ request('min_price') }}">
            <input type="number" name="max_price" placeholder="Макс. цена" value="{{ request('max_price') }}">
            <label><input type="checkbox" name="is_new" value="1" {{ request('is_new') ? 'checked' : '' }}> Новинки</label>
            <label><input type="checkbox" name="is_bestseller" value="1" {{ request('is_bestseller') ? 'checked' : '' }}> Лидеры</label>
            <label><input type="checkbox" name="is_sale" value="1" {{ request('is_sale') ? 'checked' : '' }}> Распродажа</label>
            <button type="submit">Применить</button>
        </form>
    </aside>

    <section>
        <h1>Каталог</h1>
        <div class="grid">
            @foreach($products as $product)
                <article>
                    <a href="{{ route('catalog.show', $product->slug) }}">
                        <h3>{{ $product->name }}</h3>
                    </a>
                    <div>Цена: {{ $product->price }}</div>
                    <form method="post" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <button type="submit">В корзину</button>
                    </form>
                </article>
            @endforeach
        </div>
        {{ $products->withQueryString()->links() }}
    </section>
</div>
@endsection
