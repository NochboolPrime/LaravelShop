@extends('layouts.app')

@section('content')
<h1>Оформление заказа</h1>

<form method="post" action="{{ route('checkout.store') }}">
    @csrf
    <label>Имя
        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}">
    </label>
    <label>Email
        <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}">
    </label>
    <label>Телефон
        <input type="text" name="customer_phone" value="{{ old('customer_phone') }}">
    </label>
    <label>Адрес доставки
        <textarea name="shipping_address">{{ old('shipping_address') }}</textarea>
    </label>
    <label>Адрес оплаты
        <textarea name="billing_address">{{ old('billing_address') }}</textarea>
    </label>
    <button type="submit">Подтвердить</button>
</form>
@endsection
