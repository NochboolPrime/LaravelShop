@extends('layouts.admin')

@section('admin')
<h1>Категории</h1>
<a href="{{ route('admin.categories.create') }}">Создать</a>
<table>
    <thead><tr><th>Название</th><th>Слаг</th><th>Родитель</th><th></th></tr></thead>
    <tbody>
        @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->slug }}</td>
                <td>{{ $cat->parent?->name }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $cat) }}">Редактировать</a>
                    <form method="post" action="{{ route('admin.categories.destroy', $cat) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $categories->links() }}
@endsection
