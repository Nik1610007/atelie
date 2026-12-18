<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Главная страница витрины
    public function home()
    {
        $products = Product::with('category')->orderBy('created_at', 'desc')->take(6)->get();
        $categories = Category::all();

        return view('home', compact('products', 'categories'));
    }

    // Список всех записей (с жадной загрузкой категорий)
    public function index()
    {
        $products = Product::with('category')->orderBy('created_at', 'desc')->get();

        return view('products.index', compact('products'));
    }

    // Детальный просмотр одного изделия
    public function show(Product $product)
    {
        $product->load('category');

        return view('products.show', compact('product'));
    }

    // Форма создания записи
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    // Сохранение новой записи (серверная валидация)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Изделие успешно добавлено в каталог!');
    }

    // Форма редактирования записи
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    // Обновление записи (серверная валидация)
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.show', $product)->with('success', 'Данные изделия успешно обновлены!');
    }

    // Удаление записи
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Изделие удалено из каталога.');
    }
}
