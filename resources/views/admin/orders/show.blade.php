@extends('layouts.admin')

@section('admin')
<h1>Заказ #{{ $order->id }}</h1>
<p>Статус: {{ $order->status }}</p>
<p>Итого: {{ $order->total }}</p>
<p>Покупатель: {{ $order->customer_name }} ({{ $order->customer_email }})</p>

<h2>Товары</h2>
<table>
    <thead><tr><th>Название</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead>
    <tbody>
    @foreach($order->items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->qty }}</td>
            <td>{{ number_format($item->price * $item->qty, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<h2>Изменить статус</h2>
<form method="post" action="{{ route('admin.orders.updateStatus', $order) }}">
    @csrf @method('PATCH')
    <select name="status">
        @foreach(['pending','paid','shipped','cancelled'] as $s)
            <option value="{{ $s }}" @selected($order->status === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button type="submit">Сохранить</button>
</form>
@endsection
