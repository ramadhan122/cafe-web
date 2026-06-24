<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $menus = Menu::where('is_active', true)->get();

        $last = Order::latest()->first();

        $next = $last
            ? intval(substr($last->queue_number, 1)) + 1
            : 1;

        $previewQueue =
            'A' . str_pad($next, 3, '0', STR_PAD_LEFT);

        return view('customer.index', compact(
            'menus',
            'previewQueue'
        ));
    }

    public function addToCart(Menu $menu)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['qty']++;
        } else {
            $cart[$menu->id] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'qty' => 1
            ];
        }

        session()->put('cart', $cart);

        return response()->json($this->getCartData());
    }

    public function decreaseCart(Menu $menu)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {

            $cart[$menu->id]['qty']--;

            if ($cart[$menu->id]['qty'] <= 0) {
                unset($cart[$menu->id]);
            }
        }

        session()->put('cart', $cart);

        return response()->json($this->getCartData());
    }

    public function cart()
    {
        return response()->json($this->getCartData());
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required'
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return back();
        }

        $order = DB::transaction(function () use ($request, $cart) {

            $last = Order::latest()->first();

            $next = $last
                ? intval(substr($last->queue_number, 1)) + 1
                : 1;

            $queueNumber =
                'A' . str_pad($next, 3, '0', STR_PAD_LEFT);

            $total = collect($cart)
                ->sum(fn ($item) =>
                    $item['price'] * $item['qty']
                );

            $order = Order::create([
                'queue_number' => $queueNumber,
                'customer_name' => $request->customer_name,
                'total_price' => $total,
                'payment_status' => 'pending',
                'order_status' => 'waiting'
            ]);

            foreach ($cart as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price']
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()
            ->route('receipt', $order->id);
    }

    public function receipt(Order $order)
    {
        $order->load('items.menu');

        return view('customer.receipt', compact('order'));
    }

    private function getCartData()
    {
        $cart = session()->get('cart', []);

        $total = collect($cart)->sum(
            fn ($item) =>
            $item['price'] * $item['qty']
        );

        return [
            'items' => array_values($cart),
            'total' => $total
        ];
    }
}