<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Models\Order;     // hd4px_orders
use App\Models\Payment;   // hd4px_payments
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Address;
use Illuminate\Validation\ValidationException;

class RazorpayController extends Controller
{
    public function createOrder(Request $request)
    {
        $user = $request->user();
        if (!$user) abort(401);

        $data = $request->validate([
            'address_id'     => 'required|integer',
            'payment_method' => 'required|in:upi,netbanking,card',
            'payment_meta'   => 'array'
        ]);

        // Ensure address belongs to user
        $address = Address::where('id',$data['address_id'])->where('user_id',$user->id)->first();
        if (!$address) throw ValidationException::withMessages(['address_id'=>'Invalid delivery address']);

        // Compute authoritative cart total (server-side)
        $cart   = Cart::firstOrCreate(['user_id'=>$user->id]);
        $items  = CartItem::with('product')->where('cart_id',$cart->id)->get();
        if ($items->isEmpty()) throw ValidationException::withMessages(['cart'=>'Cart is empty']);

        $amount = 0;
        foreach ($items as $ci) {
            $price  = (float)($ci->product->price ?? 0);
            $amount += $price * (int)$ci->quantity;
        }
        $amount       = round($amount, 2);
        $amountPaise  = (int) round($amount * 100);
        $currency     = config('services.razorpay.currency', 'INR');

        // Create local order (pending)
        $order = Order::create([
            'user_id'      => $user->id,
            'address_id'   => $address->id,
            'total_amount' => $amount,
            'currency'     => $currency,
            'status'       => 'pending',
            'shipping_address'   => $address->id,
            // optionally: store snapshot of address, items -> order_items table, etc.
        ]);

        // Create local payment row
        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id'  => $user->id,
            'gateway'  => 'razorpay',
            'currency' => $currency,
            'amount'   => $amount,
            'status'   => 'pending',
            'meta'     => ['method' => $data['payment_method'], 'payment_meta' => $data['payment_meta'] ?? []],
        ]);

        // Create gateway order
        $api    = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));
        $rpOrder = $api->order->create([
            'amount'          => $amountPaise,
            'currency'        => $currency,
            'receipt'         => (string)$order->id,
            'payment_capture' => 1,
            'notes'           => [
                'user_id'    => (string)$user->id,
                'order_id'   => (string)$order->id,
                'address_id' => (string)$address->id,
            ],
        ]);

        $payment->update([
            'gateway_order_id' => $rpOrder['id'] ?? null,
            'meta' => array_merge($payment->meta ?? [], ['razorpay_order' => $rpOrder]),
        ]);

        return response()->json([
            'order_id'          => $order->id,
            'payment_id'        => $payment->id,
            'key_id'            => config('services.razorpay.key_id'),
            'currency'          => $currency,
            'amount'            => $amount,
            'amount_paise'      => $amountPaise,
            'razorpay_order_id' => $rpOrder['id'],
            'prefill' => [
                'name'    => $user->name ?? '',
                'email'   => $user->email ?? '',
                'contact' => $address->phone ?? '',
            ],
        ]);
    }

    public function verify(Request $request)
    {
        $user = $request->user();
        if (!$user) abort(401);

        $data = $request->validate([
            'order_id'            => 'required|integer',   // local order id
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $order = Order::where('id',$data['order_id'])->where('user_id',$user->id)->firstOrFail();
        $payment = Payment::where('order_id',$order->id)
            ->where('gateway','razorpay')
            ->where('gateway_order_id',$data['razorpay_order_id'])
            ->firstOrFail();

        // Verify signature
        $expected = hash_hmac('sha256',
            $data['razorpay_order_id'].'|'.$data['razorpay_payment_id'],
            config('services.razorpay.key_secret')
        );

        if (!hash_equals($expected, $data['razorpay_signature'])) {
            $payment->update([
                'status'              => 'failed',
                'gateway_payment_id'  => $data['razorpay_payment_id'],
                'gateway_signature'   => $data['razorpay_signature'],
            ]);
            return response()->json(['message'=>'Signature verification failed'], 422);
        }

        DB::transaction(function () use ($order, $payment, $data) {
            $payment->update([
                'status'              => 'success',
                'gateway_payment_id'  => $data['razorpay_payment_id'],
                'gateway_signature'   => $data['razorpay_signature'],
            ]);
            $order->update(['status' => 'paid']);

            // TODO: create order_items from cart items, decrement inventory, clear cart
            $cart = Cart::where('user_id',$order->user_id)->first();
            if ($cart) {
                CartItem::where('cart_id',$cart->id)->delete();
            }
        });

        return response()->json(['message'=>'Payment verified','order_status'=>'paid']);
    }

    // (Optional) webhook endpoint for redundancy
    public function webhook(Request $request)
    {
        // Verify `X-Razorpay-Signature` with your webhook secret and update order/payment safely.
        return response()->json(['ok'=>true]);
    }
}
