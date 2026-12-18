<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Разрешаем массовое заполнение полей по ТЗ
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'quantity'
    ];

    /**
     * Связь "многие к одному": каждый товар принадлежит конкретной категории
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
