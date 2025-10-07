@extends('layouts.admin')

@section('admin')
<h1>{{ isset($product) ? 'Редактировать товар' : 'Создать товар' }}</h1>

<form method="post"
      action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($product))
        @method('PUT')
    @endif

    <label>Категория
        <select name="category_id">
            @foreach($categories as $c)
                <option value="{{ $c->id }}"
                    @selected(old('category_id', $product->category_id ?? '') == $c->id)>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </label>

    <label>Бренд
        <select name="brand_id">
            <option value="">—</option>
            @foreach($brands as $b)
                <option value="{{ $b->id }}"
                    @selected(old('brand_id', $product->brand_id ?? '') == $b->id)>
                    {{ $b->name }}
                </option>
            @endforeach
        </select>
    </label>

    <label>Название
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}">
    </label>

    <label>Слаг
        <input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}">
    </label>

    <label>SKU
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}">
    </label>

    <label>Остаток
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}">
    </label>

    <label>Цена
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}">
    </label>

    <label>Старая цена
        <input type="number" step="0.01" name="old_price" value="{{ old('old_price', $product->old_price ?? '') }}">
    </label>

    <label><input type="checkbox" name="is_active" value="1"
        @checked(old('is_active', $product->is_active ?? true))> Активен</label>

    <label><input type="checkbox" name="is_new" value="1"
        @checked(old('is_new', $product->is_new ?? false))> Новинка</label>

    <label><input type="checkbox" name="is_bestseller" value="1"
        @checked(old('is_bestseller', $product->is_bestseller ?? false))> Лидер</label>

    <label><input type="checkbox" name="is_sale" value="1"
        @checked(old('is_sale', $product->is_sale ?? false))> Распродажа</label>

    <label>Кратко
        <textarea name="short_desc">{{ old('short_desc', $product->short_desc ?? '') }}</textarea>
    </label>

    <label>Описание
        <textarea name="long_desc">{{ old('long_desc', $product->long_desc ?? '') }}</textarea>
    </label>

    <label>Изображения
        <input type="file" name="images[]" multiple>
    </label>

    @if(isset($product) && $product->images->count())
        <h3>Текущие изображения</h3>
        <ul>
            @foreach($product->images as $img)
                <li>
                    <img src="{{ asset('storage/'.$img->path) }}" width="100" alt="{{ $img->alt }}">
                </li>
            @endforeach
        </ul>
    @endif

    <button type="submit">{{ isset($product