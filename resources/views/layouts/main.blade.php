<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Интернет-витрина салона ателье')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- Общая шапка и навигационное меню -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-700">
                    Салон-ателье «Элегант»
                </a>
                <nav class="flex space-x-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-indigo-600 {{ request()->routeIs('home') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
                        Главная
                    </a>
                    <a href="{{ route('products.index') }}" class="hover:text-indigo-600 {{ request()->routeIs('products.index') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
                        Каталог изделий
                    </a>
                    @auth
                        <a href="{{ route('products.create') }}" class="hover:text-indigo-600 {{ request()->routeIs('products.create') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
                            + Добавить изделие
                        </a>
                    @endauth
                </nav>
            </div>

            <!-- Меню в зависимости от статуса авторизации -->
            <div class="flex items-center space-x-4 text-sm">
                @auth
                    <span class="text-gray-600">Мастер: <strong>{{ Auth::user()->name }}</strong></span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md transition">
                            Выйти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Вход</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium transition">
                        Регистрация
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Основной контент страницы -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Всплывающие flash-сообщения -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Общий подвал -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} Интернет-витрина салона ателье (ИП Муллагалиева Г. Г.). Все права защищены.</p>
            <p class="mt-2 sm:mt-0">Курсовой проект по ПМ.09 • Laravel & MySQL</p>
        </div>
    </footer>

</body>
</html>
