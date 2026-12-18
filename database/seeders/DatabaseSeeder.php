<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Создаем категории ателье
        $casualId = DB::table('categories')->insertGetId([
            'name' => 'Повседневная одежда',
            'slug' => 'casual-wear',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $eveningId = DB::table('categories')->insertGetId([
            'name' => 'Вечерние наряды',
            'slug' => 'evening-wear',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $outerId = DB::table('categories')->insertGetId([
            'name' => 'Верхняя одежда',
            'slug' => 'outerwear',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Создаем ровно 15 изделий ателье (по 5 в каждую категорию)
        DB::table('products')->insert([
            // Повседневная одежда
            [
                'category_id' => $casualId,
                'name' => 'Трикотажный костюм Comfort',
                'description' => 'Удобный повседневный костюм из плотного хлопкового футера.',
                'price' => 4500.00,
                'quantity' => 10,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $casualId,
                'name' => 'Платье-рубашка из льна',
                'description' => 'Летнее легкое платье прямого кроя с поясом в комплекте.',
                'price' => 3800.00,
                'quantity' => 5,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $casualId,
                'name' => 'Брюки палаццо классические',
                'description' => 'Широкие брюки из костюмной ткани с идеальной посадкой.',
                'price' => 4200.00,
                'quantity' => 7,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $casualId,
                'name' => 'Юбка-карандаш из экокожи',
                'description' => 'Стильная юбка с завышенной талией и небольшим разрезом сзади.',
                'price' => 2900.00,
                'quantity' => 4,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $casualId,
                'name' => 'Блуза шелковая базовая',
                'description' => 'Классическая блуза прямого силуэта под пиджак или брюки.',
                'price' => 3100.00,
                'quantity' => 12,
                'created_at' => now(), 'updated_at' => now(),
            ],

            // Вечерние наряды
            [
                'category_id' => $eveningId,
                'name' => 'Вечернее платье в пол',
                'description' => 'Элегантное макси-платье из атласа с открытыми плечами.',
                'price' => 12500.00,
                'quantity' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $eveningId,
                'name' => 'Коктейльное кружевное платье',
                'description' => 'Изящное платье длины миди с подкладом из натурального шелка.',
                'price' => 8900.00,
                'quantity' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $eveningId,
                'name' => 'Бархатный брючный костюм',
                'description' => 'Праздничный костюм-двойка глубокого изумрудного цвета.',
                'price' => 15000.00,
                'quantity' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $eveningId,
                'name' => 'Платье-комбинация миди',
                'description' => 'Универсальное платье на тонких бретелях из нежного муслина.',
                'price' => 4800.00,
                'quantity' => 8,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $eveningId,
                'name' => 'Жакет смокинг праздничный',
                'description' => 'Приталенный жакет с шелковыми лацканами для особых случаев.',
                'price' => 7500.00,
                'quantity' => 4,
                'created_at' => now(), 'updated_at' => now(),
            ],

            // Верхняя одежда
            [
                'category_id' => $outerId,
                'name' => 'Пальто из шерсти альпака',
                'description' => 'Классическое демисезонное пальто-халат под пояс.',
                'price' => 18500.00,
                'quantity' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $outerId,
                'name' => 'Тренч двубортный базовый',
                'description' => 'Плотный непромокаемый плащ длины макси цвета кэмел.',
                'price' => 9800.00,
                'quantity' => 5,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $outerId,
                'name' => 'Куртка-рубашка утепленная',
                'description' => 'Стильная стеганая куртка свободного кроя на осень.',
                'price' => 6400.00,
                'quantity' => 6,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $outerId,
                'name' => 'Бомбер из шерстяного букле',
                'description' => 'Укороченный теплый бомбер на молнии с трикотажными манжетами.',
                'price' => 7200.00,
                'quantity' => 4,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'category_id' => $outerId,
                'name' => 'Жилет дутый демисезонный',
                'description' => 'Удлиненный жилет на утеплителе с глубоким капюшоном.',
                'price' => 5100.00,
                'quantity' => 9,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
