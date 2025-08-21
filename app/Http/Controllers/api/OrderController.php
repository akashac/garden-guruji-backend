<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'address_id'     => ['required', 'integer', Rule::exists('hd4px_addresses', 'id')->where('user_id', $user->id)],
            'payment_method' => ['required', Rule::in(['cod', 'online'])],
            'items'          => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', Rule::exists('hd4px_products', 'id')],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
            'items.*.price'      => ['required', 'numeric', 'min:0'],
        ]);

        $address = Address::where('user_id', $user->id)->findOrFail($validated['address_id']);
        $items   = collect($validated['items']);

        $total = $items->sum(fn($i) => $i['price'] * $i['quantity']);

        return DB::transaction(function () use ($user, $address, $validated, $items, $total) {
            $order = Order::create([
                'user_id'        => $user->id,
                'address_id'     => $address->id,
                'status'         => 'pending',
                'payment_method' => $validated['payment_method'],
                'total'          => $total,
            ]);

            foreach ($items as $i) {
                $product = Product::find($i['product_id']);
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'price'      => $i['price'],
                    'quantity'   => $i['quantity'],
                    'subtotal'   => $i['price'] * $i['quantity'],
                ]);
                // (Optional) $product->decrement('stock', $i['quantity']);
            }

            return response()->json([
                'order_id' => $order->id,
                'message'  => 'Order placed successfully',
            ], 201);
        });
    }
}
