<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client = User::where('email', 'cliente@anaquel.test')->firstOrFail();

        $items = [
            ['Cien años de soledad', 1],
            ['Ficciones', 2],
        ];

        foreach ($items as [$title, $quantity]) {
            $book = Book::where('title', $title)->firstOrFail();

            Cart::updateOrCreate(
                [
                    'user_id' => $client->id,
                    'book_id' => $book->id,
                ],
                [
                    'quantity' => $quantity,
                ]
            );
        }
    }
}
