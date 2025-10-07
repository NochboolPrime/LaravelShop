@extends('layouts.admin')

@section('admin')
<h1>Редактировать бренд</h1>
<form method="post" action="{{ route('admin.brands.update', $brand) }}">
    @csrf @method('PUT')
    <label>Название <input type="text" name="name" value="{{ old('name', $brand->name) }}"></label>
    <label>Слаг <input type="text" name="slug" value="{{ old('slug', $brand->slug) }}"></label>
    <label><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $brand->is_popular))> Популярный</label>
    <button type="submit">Сохранить</button>
</form>
@endsection
