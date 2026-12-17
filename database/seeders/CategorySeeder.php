<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Infraestrutura', 'Educação', 'Tecnologia', 'Esportes', 'Cultura',
            'Alimentação', 'Sustentabilidade', 'Eventos', 'Convivência escolar', 'Outros',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'active' => true]
            );
        }
    }
}
