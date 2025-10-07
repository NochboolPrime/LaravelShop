@extends('layouts.admin')

@section('admin')
<h1>Редактировать страницу</h1>
<form method="post" action="{{ route('admin.pages.update', $page) }}">
    @csrf @method('PUT')
    <label>Заголовок <input type="text" name="title" value="{{ old('title', $page->title) }}"></label>
    <label>Слаг <input type="text" name="slug" value="{{ old('slug', $page->slug) }}"></label>
    <label>Контент <textarea name="content">{{ old('content', $page->content) }}</textarea></label>
    <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))> Опубликована</label>
    <button type="submit">Сохранить</button>
</form>
@endsection
