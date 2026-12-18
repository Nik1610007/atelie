@extends('layouts.main')

@section('title', 'Каталог изделий — Салон ателье')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Каталог изделий ателье</h1>
            <p class="text-sm text-gray-500">Всего позиций в базе: {{ $products->count() }}</p>
        </div>
        @auth
            <a href="{{ route('products.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                + Добавить изделие
            </a>
        @endauth
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">Наименование</th>
                    <th class="px-6 py-3 text-left">Категория</th>
                    <th class="px-6 py-3 text-left">Стоимость</th>
                    <th class="px-6 py-3 text-left">Остаток (шт)</th>
                    <th class="px-6 py-3 text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $product->id }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-900">
                            <a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:underline">
                                {{ $product->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <span class="px-2.5 py-1 bg-gray-100 rounded-md text-xs font-medium">
                                {{ $product->category->name ?? 'Без категории' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ number_format($product->price, 2, ',', ' ') }} ₽</td>
                        <td class="px-6 py-4 text-gray-600">{{ $product->quantity }}</td>
                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('products.show', $product) }}" class="text-gray-600 hover:text-indigo-600 font-medium">Открыть</a>
                            @auth
                                <a href="{{ route('products.edit', $product) }}" class="text-amber-600 hover:text-amber-800 font-medium">Изменить</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Вы уверены, что хотите удалить это изделие?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Удалить</button>
                                </form>
                            @endauth
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
