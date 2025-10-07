@extends('layouts.admin')

@section('admin')
<h1>Страницы</h1>
<a href="{{ route('admin.pages.create') }}">Создать</a>
<table>
    <thead><tr><th>Заголовок</th><th>Слаг</th><th>Опубликована</th><th></th></tr></thead>
    <tbody>
    @foreach($pages as $page)
        <tr>
            <td>{{ $page->title }}</td>
            <td>{{ $page->slug }}</td>
            <td>{{ $page->is_published ? 'Да' : 'Нет' }}</td>
            <td>
                <a href="{{ route('admin.pages.edit', $page) }}">Редактировать</a>
                <form method="post" action="{{ route('admin.pages.destroy', $page) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $pages->links() }}
@endsection
