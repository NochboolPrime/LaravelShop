@extends('layouts.admin')

@section('admin')
<h1>Создать категорию</h1>
<form method="post" action="{{ route('admin.categories.store') }}">
    @csrf
    <label>Название <input type="text" name="name" value="{{ old('name') }}"></label>
    <label>Слаг <input type="text" name="slug" value="{{ old('slug') }}"></label>
    <label>Родитель
        <select name="parent_id">
            <option value="">—</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
    </label>
    <label><input type="checkbox" name="is_active" value="1" checked> Активна</label>
    <button type="submit">Сохранить</button>
</form>
@endsection
