<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Room::create([
        'title' => 'Стандартный номер',
        'type' => 'Стандарт',
        'price' => 3500,
        'description' => 'Уютный номер с одной кроватью и видом на город.',
        'is_available' => true
    ]);

    \App\Models\Room::create([
        'title' => 'Семейный люкс',
        'type' => 'Семейный',
        'price' => 6500,
        'description' => 'Просторный номер с двумя кроватями и гостиной.',
        'is_available' => true
    ]);

    \App\Models\Room::create([
        'title' => 'Деловой номер',
        'type' => 'Стандарт',
        'price' => 4500,
        'description' => 'Номер с рабочим столом и быстрым Wi-Fi.',
        'is_available' => true
    ]);
}
}
