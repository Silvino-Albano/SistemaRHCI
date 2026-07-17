<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Kria user teste ida ba role hotu-hotu, atu bele testa login.
     * Hotu-hotu uza password: password123
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Ana Freitas',
                'email'    => 'funcionario@rh.tl',
                'role'     => User::ROLE_FUNCIONARIO,
            ],
            [
                'name'     => 'João Ximenes',
                'email'    => 'diretor@rh.tl',
                'role'     => User::ROLE_DIRETOR,
            ],
            [
                'name'     => 'Maria Soares',
                'email'    => 'presidente@rh.tl',
                'role'     => User::ROLE_PRESIDENTE,
            ],
            [
                'name'     => 'Carlos Belo',
                'email'    => 'conselheiro@rh.tl',
                'role'     => User::ROLE_CONSELHEIRO,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'role'              => $data['role'],
                    'password'          => Hash::make('password123'),
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->command->info('Test users kria ona:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Funsionáriu', 'funcionario@rh.tl', 'password123'],
                ['Diretór', 'diretor@rh.tl', 'password123'],
                ['Prezidente', 'presidente@rh.tl', 'password123'],
                ['Konsellu', 'conselheiro@rh.tl', 'password123'],
            ]
        );
    }
}
