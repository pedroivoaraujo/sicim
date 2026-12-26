<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateSicimUserCommand extends Command
{
    protected $signature = 'sicim:create-user {name} {email} {password}';

    protected $description = 'Cria ou atualiza um usuário autorizado para a Área Restrita do SICIM';

    public function handle(): int
    {
        $user = User::updateOrCreate(
            ['email' => $this->argument('email')],
            [
                'name' => $this->argument('name'),
                'password' => $this->argument('password'),
            ]
        );

        $this->info("Usuário {$user->email} pronto para acesso à Área Restrita.");

        return self::SUCCESS;
    }
}
