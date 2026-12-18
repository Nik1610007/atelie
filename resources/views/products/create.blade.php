@extends('layouts.main')

@section('title', 'Добавление изделия — Салон ателье')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Вернуться в каталог</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Добавление нового изделия</h1>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Наименование изделия *</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 border p-2 shadow-sm">
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">Категория *</label>
                <select name="category_id" id="category_id" required class="mt-1 block w-full rounded-md border-gray-300 border p-2 shadow-sm">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Описание / Ткань / Особенности кроя</label>
                <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 border p-2 shadow-sm">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Стоимость пошива (₽) *</label>
                    <input type="number" name="price" id="price" step="0.01" min="0" value="{{ old('price') }}" required class="mt-1 block w-full rounded-md border-gray-300 border p-2 shadow-sm">
                </div>
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700">Доступно (шт) *</label>
                    <input type="number" name="quantity" id="quantity" min="0" value="{{ old('quantity', 1) }}" required class="mt-1 block w-full rounded-md border-gray-300 border p-2 shadow-sm">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-sm transition">
                    Сохранить в базу данных
                </button>
            </div>
        </form>
    </div>
@endsection
