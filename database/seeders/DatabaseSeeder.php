<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@vibracadiz.es'],
            [
                'name' => 'Admin Vibra Cádiz',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'usuario@vibracadiz.es'],
            [
                'name' => 'Usuario Prueba',
                'password' => Hash::make('user1234'),
                'role' => 'user',
            ]
        );

        $categories = ['Conciertos', 'Carnaval', 'Teatro', 'Gastronomía', 'Deportes', 'Cultura'];
        foreach ($categories as $catName) {
            Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName]
            );
        }

        $carnaval = Category::where('slug', 'carnaval')->first();
        $conciertos = Category::where('slug', 'conciertos')->first();

        Event::firstOrCreate(
            ['title' => 'Gran Final del COAC 2027'],
            [
                'category_id' => $carnaval->id,
                'user_id' => $admin->id,
                'description' => 'La noche más esperada del Carnaval de Cádiz en el Gran Teatro Falla.',
                'event_date' => '2027-02-05 20:30:00',
                'municipality' => 'Cádiz',
                'venue' => 'Gran Teatro Falla',
                'price' => 45.00,
                'capacity' => 1200,
                'is_external' => false,
            ]
        );

        Event::firstOrCreate(
            ['title' => 'Noche de Flamenco en la Viña'],
            [
                'category_id' => $conciertos->id,
                'user_id' => $admin->id,
                'description' => 'Recital acústico al aire libre con artistas gaditanos.',
                'event_date' => '2027-01-16 21:00:00',
                'municipality' => 'Cádiz',
                'venue' => 'Baluarte de la Candelaria',
                'price' => 18.50,
                'capacity' => 300,
                'is_external' => false,
            ]
        );
    }
}