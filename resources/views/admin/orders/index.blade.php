@extends('layouts.admin')

@section('admin')
<h1>Заказы</h1>
<table>
    <thead><tr><th>ID</th><th>Статус</th><th>Итого</th><th>Покупатель</th><th></th></tr></thead>
    <tbody>
    @foreach($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->total }}</td>
            <td>{{ $order->customer_name }} ({{ $order->customer_email }})</td>
            <td><a href="{{ route('admin.orders.show', $order) }}">Открыть</a></td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $orders->links() }}
@endsection
