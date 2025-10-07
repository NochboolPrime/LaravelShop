@extends('layouts.admin')

@section('admin')
<h1>Редактировать категорию</h1>
<form method="post" action="{{ route('admin.categories.update', $category) }}">
    @csrf @method('PUT')
    <label>Название <input type="text" name="name" value="{{ old('name', $category->name) }}"></label>
    <label>Слаг <input type="text" name="slug" value="{{ old('slug', $category->slug) }}"></label>
    <label>Родитель
        <select name="parent_id">
            <option value="">—</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </label>
    <label><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> Активна</label>
    <button type="submit">Сохранить</button>
</form>
@endsection
