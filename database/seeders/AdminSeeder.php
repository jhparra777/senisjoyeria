<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Crea (o actualiza) el administrador.
     * Define ADMIN_EMAIL y ADMIN_PASSWORD en .env; si no hay clave, se genera una y se muestra aquí.
     */
    public function run(): void
    {
        $email    = env('ADMIN_EMAIL', 'admin@senisjoyeria.com');
        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Administrador', 'password' => Hash::make($password)]
        );

        $this->command->info("Administrador: {$email}");
        if (! env('ADMIN_PASSWORD')) {
            $this->command->warn("Clave generada (guárdala ahora): {$password}");
        }
    }
}
