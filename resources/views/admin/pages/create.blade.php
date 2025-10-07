@extends('layouts.admin')

@section('admin')
<h1>Создать страницу</h1>
<form method="post" action="{{ route('admin.pages.store') }}">
    @csrf
    <label>Заголовок <input type="text" name="title" value="{{ old('title') }}"></label>
    <label>Слаг <input type="text" name="slug" value="{{ old('slug') }}"></label>
    <label>Контент <textarea name="content">{{ old('content') }}</textarea></label>
    <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))> Опубликована</label>
    <button type="submit">Сохранить</button>
</form>
@endsection
