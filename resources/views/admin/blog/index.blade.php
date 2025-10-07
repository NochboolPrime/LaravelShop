@extends('layouts.admin')

@section('admin')
<h1>Блог</h1>
<a href="{{ route('admin.blog.create') }}">Создать</a>
<table>
    <thead><tr><th>Заголовок</th><th>Слаг</th><th>Опубликован</th><th>Дата</th><th></th></tr></thead>
    <tbody>
    @foreach($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>{{ $post->slug }}</td>
            <td>{{ $post->is_published ? 'Да' : 'Нет' }}</td>
            <td>{{ $post->published_at }}</td>
            <td>
                <a href="{{ route('admin.blog.edit', $post) }}">Редактировать</a>
                <form method="post" action="{{ route('admin.blog.destroy', $post) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $posts->links() }}
@endsection
