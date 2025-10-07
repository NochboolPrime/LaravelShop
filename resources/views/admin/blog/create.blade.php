@extends('layouts.admin')

@section('admin')
<h1>Создать пост</h1>
<form method="post" action="{{ route('admin.blog.store') }}">
    @csrf
    <label>Заголовок <input type="text" name="title" value="{{ old('title') }}"></label>
    <label>Слаг <input type="text" name="slug" value="{{ old('slug') }}"></label>
    <label>Кратко <textarea name="excerpt">{{ old('excerpt') }}</textarea></label>
    <label>Контент <textarea name="content">{{ old('content') }}</textarea></label>
    <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))> Опубликован</label>
    <label>Дата публикации <input type="datetime-local" name="published_at" value="{{ old('published_at') }}"></label>
    <button type="submit">Сохранить</button>
</form>
@endsection
