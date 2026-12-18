@extends('layouts.main')

@section('title', 'Главная — Интернет-витрина салона ателье')

@section('content')
    <div class="bg-indigo-700 text-white rounded-2xl p-8 sm:p-12 mb-10 shadow-md">
        <h1 class="text-3xl sm:text-4xl font-bold mb-4">Индивидуальный пошив и готовые изделия</h1>
        <p class="text-indigo-100 text-lg max-w-2xl mb-6">
            Добро пожаловать в интернет-витрину нашего салона-ателье. Ознакомьтесь с актуальным ассортиментом повседневной, вечерней и верхней одежды.
        </p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('products.index') }}" class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-lg shadow hover:bg-indigo-50 transition">
                Перейти в полный каталог
            </a>
            @auth
                <a href="{{ route('products.create') }}" class="px-6 py-3 bg-indigo-600 border border-indigo-400 text-white font-semibold rounded-lg hover:bg-indigo-500 transition">
                    + Добавить новое изделие
                </a>
            @endauth
        </div>
    </div>

    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Новинки витрины</h2>
        <a href="{{ route('products.index') }}" class="text-indigo-600 hover:underline text-sm font-medium">Смотреть все &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-full mb-3">
                        {{ $product->category->name ?? 'Без категории' }}
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        <a href="{{ route('products.show', $product) }}" class="hover:text-indigo-600">
                            {{ $product->name }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ $product->description ?? 'Описание отсутствует.' }}
                    </p>
                </div>
                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-lg font-bold text-gray-900">{{ number_format($product->price, 2, ',', ' ') }} ₽</span>
                    <a href="{{ route('products.show', $product) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        Подробнее &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
