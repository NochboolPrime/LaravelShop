@extends('layouts.app')

@section('content')
<article>
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->short_desc }}</p>
    <div>Цена: {{ $product->price }}</div>
    @if($product->images->count())
        <div class="images">
            @foreach($product->images as $img)
                <img src="{{ asset('storage/'.$img->path) }}" alt="{{ $img->alt ?? $product->name }}">
            @endforeach
        </div>
    @endif
    <form method="post" action="{{ route('cart.add', $product) }}">
        @csrf
        <button type="submit">Добавить в корзину</button>
    </form>
</article>
@endsection
