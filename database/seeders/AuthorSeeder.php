<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Gabriel García Márquez',
                'bio' => 'Escritor colombiano, premio Nobel de Literatura en 1982.'
            ],
            [
                'name' => 'Julio Cortázar',
                'bio' => 'Escritor argentino, referente de la narrativa experimental latinoamericano.'
            ],
            [
                'name' => 'Jorge Luis Borges',
                'bio' => 'Escritor argentino, conocido por sus cuentos y ensayos sobre el laberinto, el tiempo y la biblioteca.'
            ],
            [
                'name' => 'Ernesto Sabato',
                'bio' => 'Escritor y científico argentino, autor de novelas como "El túnel".'
            ],
            [
                'name' => 'Isabel Allende',
                'bio' => 'Escritora chilena, reconocida por "La casa de los espíritus".'
            ],
            [
                'name' => 'Horacio Quiroga',
                'bio' => 'Escritor uruguayo, maestro del cuento con temas de la selva misionera.'
            ],
            [
                'name' => 'Gabriela Mistral',
                'bio' => 'Poeta chilena, premio Nobel de Literatura en 1945.'
            ],
        ];

        foreach($authors as $author) {
            Author::firstOrCreate(
                ['name' => $author['name']],
                ['bio' => $author['bio']]
            );
        }
    }
}
