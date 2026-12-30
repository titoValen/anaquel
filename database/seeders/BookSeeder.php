<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Cien años de soledad',
                'description' => 'La historia de la familia Buendía a lo largo de siete generaciones en el pueblo de Macondo.',
                'price' => 15000,
                'stock' => 10,
                'cover_image' => "https://www.rae.es/sites/default/files/portada_cien_anos_de_soledad_0.jpg",
                'published_year' => 1967,
                'category' => 'Novela',
                'authors' => ['Gabriel García Márquez']
            ],
            [
                'title' => 'Crónica de una muerte anunciada',
                'description' => 'La reconstrucción de la muerte de Santiago Nasar, anunciada en un pueblo donde todos lo sabían.',
                'price' => 9500,
                'stock' => 8,
                'cover_image' => 'https://www.penguinlibros.com/ar/4264593/cronica-de-una-muerte-anunciada.jpg',
                'published_year' => 1981,
                'category' => 'Novela',
                'authors' => ['Gabriel García Márquez']
            ],
            [
                'title' => 'Rayuela',
                'description' => 'Novela experimental que puede leerse en orden lineal o siguiendo el orden propuesto por el autor.',
                'price' => 14000,
                'stock' => 5,
                'cover_image' => 'https://www.penguinlibros.com/pe/1717972/rayuela.jpg',
                'published_year' => 1963,
                'category' => 'Novela',
                'authors' => ['Julio Cortázar']
            ],
            [
                'title' => 'Ficciones',
                'description' => 'Colección de cuentos que explora laberintos, bibliotecas infinitas y mundos imaginarios.',
                'price' => 8000,
                'stock' => 12,
                'cover_image' => 'https://www.penguinlibros.com/cl/7322514/ficciones.jpg',
                'published_year' => 1944,
                'category' => 'Cuento',
                'authors' => ['Jorge Luis Borges']
            ],
            [
                'title' => 'El túnel',
                'description' => 'Un pintor confiesa el asesinato de la mujer que amaba en una mirada intensa y obsesiva.',
                'price' => 7000,
                'stock' => 6,
                'cover_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnInX6PLdpMvNtkw03dChlef6pVtkY5T_tKTv3WfVYb1S1dW2RZxS9MFGI&s=10',
                'published_year' => 1948,
                'category' => 'Novela',
                'authors' => ['Ernesto Sabato']
            ],
            [
                'title' => 'La casa de los espíritus',
                'description' => 'Saga de tres generaciones de la familia Trueba, marcada por la historia de Chile.',
                'price' => 6500,
                'stock' => 9,
                'cover_image' => 'https://images.librotea.com/uploads/media/2022/11/17/la-casa-de-los-espiritus.jpg',
                'published_year' => 1982,
                'category' => 'Novela',
                'authors' => ['Isabel Allende']
            ],
            [
                'title' => 'Cuentos de amor, de locura y de muerte',
                'description' => 'Relatos ambientados en la selva misionera, con temas de pasión y muerte.',
                'price' => 6500,
                'stock' => 9,
                'cover_image' => 'https://storage-aws-production.publica.la/libreria-patagonia/issues/2019/09/xU53pIPzUPO5YgGU/1568342648_cover.jpg',
                'published_year' => 1917,
                'category' => 'Cuento',
                'authors' => ['Horacio Quiroga']
            ],
            [
                'title' => 'Desolación',
                'description' => 'Primer libro de poemas de Gabriela Mistral, marcado por el dolor y la pérdida.',
                'price' => 5500,
                'stock' => 4,
                'cover_image' => 'https://www.libreriaberkana.com/media/img/portadas/desolacion_9788418694257.jpg',
                'published_year' => 1922,
                'category' => 'Poesía',
                'authors' => ['Gabriela Mistral']
            ],
        ];

        foreach($books as $date) {
            $category = Category::where('name', $date['category'])->first();

            $book = Book::create([
                'category_id' => $category->id,
                'title' => $date['title'],
                'description' => $date['description'],
                'price' => $date['price'],
                'stock' => $date['stock'],
                'cover_image' => $date['cover_image'],
                'published_year' => $date['published_year'],
                'is_active' => true,
            ]);

            $authorsIds = Author::whereIn('name', $date['authors'])->pluck('id');
            $book->authors()->attach($authorsIds);
        }
    }
}
