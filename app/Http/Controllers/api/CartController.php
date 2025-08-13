<?php

// app/Http/Controllers/api/CartController.php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\{Cart, CartItem, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /** Ensure a cart exists for the auth user */
    private function getOrCreateCart(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    /** GET /cart */
    public function show(Request $request)
    {
        $userId = $request->user()->id;
        $cart = $this->getOrCreateCart($userId)
            ->load(['items.product:id,name,slug,price,image']);

        return $this->cartResponse($cart);
    }

    /** POST /cart/items  { product_id, quantity? } (quantity default 1; adds or increments) */
    public function addItem(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:hd4px_products,id',
            'quantity'   => 'sometimes|integer|min:1'
        ]);
        $qty = $data['quantity'] ?? 1;

        $cart = $this->getOrCreateCart($request->user()->id);

        $item = CartItem::firstOrNew([
            'cart_id'    => $cart->id,
            'product_id' => $data['product_id'],
        ]);

        $item->quantity = ($item->exists ? $item->quantity : 0) + $qty;
        $item->save();

        $cart->load('items.product:id,name,slug,price,image');

        return $this->cartResponse($cart, 201);
    }

    /** PATCH /cart/items/{product}  { quantity }  -> sets quantity (<=0 deletes) */
    public function updateItem(Request $request, Product $product)
    {
        $payload = $request->validate(['quantity' => 'required|integer']);
        $cart = $this->getOrCreateCart($request->user()->id);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if (!$item) {
            return response()->json(['message' => 'Item not found in cart'], 404);
        }

        if ($payload['quantity'] <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $payload['quantity']]);
        }

        $cart->load('items.product:id,name,slug,price,image');
        return $this->cartResponse($cart);
    }

    /** DELETE /cart/items/{product} */
    public function removeItem(Request $request, Product $product)
    {
        $cart = $this->getOrCreateCart($request->user()->id);

        CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->delete();

        $cart->load('items.product:id,name,slug,price,image');
        return $this->cartResponse($cart);
    }

    /** DELETE /cart (clear) */
    public function clear(Request $request)
    {
        $cart = $this->getOrCreateCart($request->user()->id);
        CartItem::where('cart_id', $cart->id)->delete();
        return $this->cartResponse($cart->load('items.product'));
    }

    /** POST /cart/merge  { items: [{product_id, quantity}] }  (merge guest cart) */
    public function merge(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:hd4px_products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart($request->user()->id);

        DB::transaction(function () use ($cart, $data) {
            foreach ($data['items'] as $row) {
                $item = CartItem::firstOrNew([
                    'cart_id'    => $cart->id,
                    'product_id' => $row['product_id'],
                ]);
                $item->quantity = ($item->exists ? $item->quantity : 0) + $row['quantity'];
                $item->save();
            }
        });

        $cart->load('items.product:id,name,slug,price,image');
        return $this->cartResponse($cart);
    }

    private function cartResponse(Cart $cart, int $status = 200)
    {
        $items = $cart->items->map(function ($i) {
            $p = $i->product;
            return [
                'product_id' => $p->id,
                'name'       => $p->name,
                'slug'       => $p->slug,
                'image'      => $p->image_url,      // accessor on Product
                'price'      => (float) $p->price,
                'quantity'   => (int) $i->quantity,
                'subtotal'   => (float) $p->price * $i->quantity,
            ];
        })->values();

        return response()->json([
            'items'  => $items,
            'totals' => [
                'count' => (int) $items->sum('quantity'),
                'price' => (float) $items->sum(fn($r) => $r['subtotal']),
            ],
        ], $status);
    }
}
