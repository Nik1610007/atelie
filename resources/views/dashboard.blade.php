<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Панель управления ателье | Каталог изделий') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Кнопка добавления нового изделия -->
                <div class="flex justify-between items-center mb-6" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h3 class="text-lg font-medium text-gray-900">Текущий ассортимент (Минимум 15 позиций по ТЗ)</h3>
                    <a href="{{ route('products.create') }}" style="display: inline-flex; align-items: center; padding: 8px 16px; background-color: #4f46e5; color: white; border-radius: 6px; font-weight: 6px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em; text-decoration: none;">
                        + Добавить изделие
                    </a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg" style="margin-bottom: 16px; padding: 16px; background-color: #d1fae5; color: #065f46; border-radius: 8px;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Таблица вывода товаров согласно ТЗ -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border" style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb;">
                        <thead style="background-color: #f9fafb;">
                            <tr>
                                <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e5e7eb;">ID</th>
                                <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e5e7eb;">Наименование</th>
                                <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e5e7eb;">Категория</th>
                                <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e5e7eb;">Описание</th>
                                <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e5e7eb;">Цена</th>
                                <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e5e7eb;">Доступно (шт)</th>
                                <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e5e7eb;">Действия</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: white;">
                            @foreach($products as $product)
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 16px 24px; font-size: 14px; color: #6b7280;">{{ $product->id }}</td>
                                    <td style="padding: 16px 24px; font-size: 14px; font-weight: 500; color: #111827;">{{ $product->name }}</td>
                                    <td style="padding: 16px 24px; font-size: 14px; color: #6b7280;">{{ $product->category->name }}</td>
                                    <td style="padding: 16px 24px; font-size: 14px; color: #6b7280;">{{ $product->description }}</td>
                                    <td style="padding: 16px 24px; font-size: 14px; font-weight: 600; color: #111827;">{{ number_format($product->price, 2, ',', ' ') }} ₽</td>
                                    <td style="padding: 16px 24px; font-size: 14px; color: #6b7280; text-align: center;">{{ $product->quantity }}</td>
                                    <td style="padding: 16px 24px; font-size: 14px; font-weight: 500;">
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить это изделие?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="color: #dc2626; background: none; border: none; font-weight: 600; cursor: pointer;">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
