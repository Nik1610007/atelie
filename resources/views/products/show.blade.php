@extends('layouts.main')

@section('title', $product->name . ' — Салон ателье')

@section('content')
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Вернуться в каталог</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 max-w-3xl">
        <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
            <div>
                <span class="inline-block px-3 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-full mb-2">
                    Категория: {{ $product->category->name ?? 'Не указана' }}
                </span>
                <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-indigo-700">{{ number_format($product->price, 2, ',', ' ') }} ₽</div>
                <div class="text-sm text-gray-500 mt-1">Доступно для заказа: <strong>{{ $product->quantity }} шт.</strong></div>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-6 mb-8">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-400 mb-2">Описание изделия и особенности кроя</h2>
            <p class="text-gray-700 leading-relaxed">
                {{ $product->description ?: 'Подробное описание для данного изделия пока не добавлено.' }}
            </p>
        </div>

        @auth
            <div class="border-t border-gray-100 pt-6 flex items-center gap-4">
                <a href="{{ route('products.edit', $product) }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-lg transition">
                    Редактировать изделие
                </a>
                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Удалить это изделие безвозвратно?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition">
                        Удалить
                    </button>
                </form>
            </div>
        @endauth
    </div>
@endsection
