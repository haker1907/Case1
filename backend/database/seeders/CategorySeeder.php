<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Доходы
            ['name' => 'Заработная плата', 'type' => 'income', 'user_id' => null],
            ['name' => 'Иные доходы', 'type' => 'income', 'user_id' => null],
            
            // Расходы
            ['name' => 'Продукты питания', 'type' => 'expense', 'user_id' => null],
            ['name' => 'Транспорт', 'type' => 'expense', 'user_id' => null],
            ['name' => 'Мобильная связь', 'type' => 'expense', 'user_id' => null],
            ['name' => 'Интернет', 'type' => 'expense', 'user_id' => null],
            ['name' => 'Развлечения', 'type' => 'expense', 'user_id' => null],
            ['name' => 'Другое', 'type' => 'expense', 'user_id' => null],
        ];

        foreach ($categories as $category) {
            // Проверяем, не существует ли уже такая категория
            $exists = DB::table('categories')
                ->where('name', $category['name'])
                ->where('type', $category['type'])
                ->whereNull('user_id')
                ->exists();

            if (!$exists) {
                DB::table('categories')->insert([
                    'name' => $category['name'],
                    'type' => $category['type'],
                    'user_id' => $category['user_id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
