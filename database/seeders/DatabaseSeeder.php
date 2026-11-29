<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear los usuarios de prueba.

        $admin = User::firstOrNew([
            'email' => 'admin@academiasapi.com',
        ]);

        $admin->name = 'Administrador';
        $admin->password = Hash::make('Admin12345');
        $admin->role = 'admin';
        $admin->save();

        $userA = User::firstOrNew([
            'email' => 'usuario1@academiasapi.com',
        ]);

        $userA->name = 'Usuario Uno';
        $userA->password = Hash::make('User12345');
        $userA->role = 'user';
        $userA->save();

        $userB = User::firstOrNew([
            'email' => 'usuario2@academiasapi.com',
        ]);

        $userB->name = 'Usuario Dos';
        $userB->password = Hash::make('User12345');
        $userB->role = 'user';
        $userB->save();


        // 2. Crear una academia para cada usuario.

        $academyA = $userA->academies()->updateOrCreate(
            ['name' => 'Academia Almería'],
            [
                'description' => 'Academia de formación tecnológica.',
                'address' => 'Calle Mayor 10, Almería',
                'phone' => '950123456',
                'email' => 'almeria@academiasapi.com',
            ]
        );

        $academyB = $userB->academies()->updateOrCreate(
            ['name' => 'Academia Granada'],
            [
                'description' => 'Academia de formación profesional.',
                'address' => 'Calle Real 20, Granada',
                'phone' => '958123456',
                'email' => 'granada@academiasapi.com',
            ]
        );


        // 3. Crear cursos para cada academia.

        $courseA = $academyA->courses()->updateOrCreate(
            ['name' => 'Desarrollo Web'],
            [
                'description' => 'Curso de desarrollo web con Laravel.',
                'start_date' => '2026-12-01',
                'end_date' => '2027-03-01',
                'capacity' => 3,
            ]
        );

        $courseB = $academyB->courses()->updateOrCreate(
            ['name' => 'Bases de Datos'],
            [
                'description' => 'Curso de bases de datos y SQL.',
                'start_date' => '2026-12-01',
                'end_date' => '2027-03-01',
                'capacity' => 2,
            ]
        );


        // 4. Crear estudiantes asignados a sus creadores.

        $studentA1 = $userA->students()->updateOrCreate(
            ['email' => 'ana@example.com'],
            [
                'name' => 'Ana',
                'surname' => 'García',
                'phone' => '600111111',
                'date_of_birth' => '2000-05-15',
            ]
        );

        $studentA2 = $userA->students()->updateOrCreate(
            ['email' => 'luis@example.com'],
            [
                'name' => 'Luis',
                'surname' => 'Martínez',
                'phone' => '600222222',
                'date_of_birth' => '2001-08-20',
            ]
        );

        $studentB1 = $userB->students()->updateOrCreate(
            ['email' => 'marta@example.com'],
            [
                'name' => 'Marta',
                'surname' => 'López',
                'phone' => '600333333',
                'date_of_birth' => '1999-03-10',
            ]
        );

        $studentB2 = $userB->students()->updateOrCreate(
            ['email' => 'pablo@example.com'],
            [
                'name' => 'Pablo',
                'surname' => 'Sánchez',
                'phone' => '600444444',
                'date_of_birth' => '2002-11-25',
            ]
        );


        // 5. Crear matrículas iniciales.

        // Curso de Desarrollo Web: dos estudiantes.
        $courseA->students()->syncWithoutDetaching([
            $studentA1->id => ['enrolled_at' => now()],
            $studentB1->id => ['enrolled_at' => now()],
        ]);

        // Curso de Bases de Datos: capacidad completa.
        $courseB->students()->syncWithoutDetaching([
            $studentB1->id => ['enrolled_at' => now()],
            $studentB2->id => ['enrolled_at' => now()],
        ]);
    }
}
