<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Создает категории по умолчанию для всех пользователей
     */
    public function up(): void
    {
        $defaultCategories = [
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

        foreach ($defaultCategories as $category) {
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

    /**
     * Reverse the migrations.
     * Удаляет только категории по умолчанию (user_id = null)
     */
    public function down(): void
    {
        DB::table('categories')
            ->whereNull('user_id')
            ->whereIn('name', [
                'Заработная плата',
                'Иные доходы',
                'Продукты питания',
                'Транспорт',
                'Мобильная связь',
                'Интернет',
                'Развлечения',
                'Другое'
            ])
            ->delete();
    }
};
