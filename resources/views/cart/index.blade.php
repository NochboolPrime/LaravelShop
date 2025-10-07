@extends('layouts.app')

@section('content')
<h1>Корзина</h1>

@if($cart->items->isEmpty())
    <p>Корзина пуста.</p>
@else
    <table>
        <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Итого</th><th></th></tr></thead>
        <tbody>
        @foreach($cart->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->price }}</td>
                <td>
                    <form method="post" action="{{ route('cart.update', $item) }}">
                        @csrf @method('PATCH')
                        <input type="number" name="qty" value="{{ $item->qty }}" min="1">
                        <button type="submit">Обновить</button>
                    </form>
                </td>
                <td>{{ $item->qty * $item->price }}</td>
                <td>
                    <form method="post" action="{{ route('cart.remove', $item) }}">
                        @csrf @method('DELETE')
                        <button type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p>Итого: {{ $cart->total() }}</p>

    <form method="post" action="{{ route('cart.clear') }}">
        @csrf @method('DELETE')
        <button type="submit">Очистить корзину</button>
    </form>

    @auth
        <a href="{{ route('checkout.index') }}">Оформить заказ</a>
    @endauth
@endif
@endsection
