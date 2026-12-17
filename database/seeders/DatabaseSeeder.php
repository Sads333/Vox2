<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\BudgetProject;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $demoUsers = [
            ['Estudante VOX', 'estudante@vox.local', 'student'],
            ['Professora VOX', 'professor@vox.local', 'moderator'],
            ['Administrador VOX', 'admin@vox.local', 'admin'],
        ];

        foreach ($demoUsers as [$name, $email, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'role' => $role, 'password' => 'password']
            );
        }

        $achievements = [
            ['Primeira Proposta', 'primeira-proposta', 'Publicou a primeira ideia na plataforma.', 'award'],
            ['Voz Ativa', 'voz-ativa', 'Participou ativamente das discussões.', 'message'],
            ['Cidadão Consciente', 'cidadao-consciente', 'Participou de votações escolares.', 'check'],
            ['Agente de Mudança', 'agente-de-mudanca', 'Teve uma proposta aprovada ou concluída.', 'spark'],
            ['Colaborador da Comunidade', 'colaborador-comunidade', 'Contribuiu para decisões da comunidade.', 'users'],
        ];

        foreach ($achievements as [$name, $slug, $description, $icon]) {
            Achievement::updateOrCreate(['slug' => $slug], compact('name', 'slug', 'description', 'icon'));
        }

        $projects = [
            ['Reforma da quadra', 'Melhorias no piso e estruturas da quadra escolar.', 5000],
            ['Equipamentos de informática', 'Computadores e periféricos para atividades escolares.', 3000],
            ['Biblioteca', 'Livros e mobiliário para ampliar a biblioteca.', 2000],
            ['Espaço de convivência', 'Mesas, sombra e acessibilidade para convivência.', 1500],
        ];

        foreach ($projects as [$title, $description, $cost]) {
            BudgetProject::updateOrCreate(['title' => $title], [
                'description' => $description,
                'estimated_cost' => $cost,
                'active' => true,
            ]);
        }
    }
}
