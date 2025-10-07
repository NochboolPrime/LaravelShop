@extends('layouts.admin')

@section('admin')
<h1>Бренды</h1>
<a href="{{ route('admin.brands.create') }}">Создать</a>
<table>
    <thead><tr><th>Название</th><th>Слаг</th><th>Популярный</th><th></th></tr></thead>
    <tbody>
    @foreach($brands as $brand)
        <tr>
            <td>{{ $brand->name }}</td>
            <td>{{ $brand->slug }}</td>
            <td>{{ $brand->is_popular ? 'Да' : 'Нет' }}</td>
            <td>
                <a href="{{ route('admin.brands.edit', $brand) }}">Редактировать</a>
                <form method="post" action="{{ route('admin.brands.destroy', $brand) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $brands->links() }}
@endsection
