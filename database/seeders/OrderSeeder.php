<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client = User::where('email', 'cliente@anaquel.test')->first();

        $desolacion = Book::where('title', 'Desolación')->first();
        $ficciones = Book::where('title', 'Ficciones')->first();
        $rayuela = Book::where('title', 'Rayuela')->first();

        $this->createOrder($client, 'pagado', 'Avenida Siempreviva', [
            [$ficciones, 1],
            [$rayuela, 2]
        ]);

        $this->createOrder($client, 'pendiente', 'Calle principal', [
            [$desolacion, 1],
        ]);
    }
    
    private function createOrder(User $user, string $status, string $address, array $items): Order
    {
        $total = 0;
        foreach ($items as [$book, $amount]) {
            $total += $book->price * $amount;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'status' => $status,
            'total' => $total,
            'shipping_address' => $address
        ]);

        foreach ($items as [$book, $amount]) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'quantity' => $amount,
                'unit_price' => $book->price
            ]);
        }

        if ($status === 'pagado') {
            Payment::create([
                'order_id' => $order->id,
                'mp_preference_id' => null,
                'mp_payment_id' => 'SANDBOX-' . $order->id,
                'status' => 'approved',
                'amount' => $total,
                'raw_response' => null
            ]);
        }

        return $order;
    }
}
