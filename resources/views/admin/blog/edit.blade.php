@extends('layouts.admin')

@section('admin')
<h1>Редактировать пост</h1>
<form method="post" action="{{ route('admin.blog.update', $post) }}">
    @csrf @method('PUT')
    <label>Заголовок <input type="text" name="title" value="{{ old('title', $post->title) }}"></label>
    <label>Слаг <input type="text" name="slug" value="{{ old('slug', $post->slug) }}"></label>
    <label>Кратко <textarea name="excerpt">{{ old('excerpt', $post->excerpt) }}</textarea></label>
    <label>Контент <textarea name="content">{{ old('content', $post->content) }}</textarea></label>
    <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))> Опубликован</label>
    <label>Дата публикации <input type="datetime-local" name="published_at" value="{{ old('published_at', \Illuminate\Support\Str::of($post->published_at)->replace(' ', 'T')) }}"></label>
    <button type="submit">Сохранить</button>
</form>
@endsection
