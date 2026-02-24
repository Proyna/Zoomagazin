<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebController extends Controller
{
    public function catalog(){
        $array = DB::table('Products')->get();

        return view('catalog',compact('array'));
    }

    public function glavka(){
        $popularProducts = DB::table('home_showcase_products as hsp')
            ->leftJoin('Products as p', 'p.id', '=', 'hsp.product_id')
            ->selectRaw('hsp.id as showcase_id')
            ->selectRaw('hsp.product_id as product_id')
            ->selectRaw('COALESCE(hsp.name, p.name) as name')
            ->selectRaw('COALESCE(hsp.description, p.description) as description')
            ->selectRaw('COALESCE(hsp.cost, p.cost) as cost')
            ->selectRaw('COALESCE(hsp.img, p.img) as img')
            ->orderBy('hsp.sort_order')
            ->orderBy('hsp.id')
            ->get();

        if ($popularProducts->isEmpty()) {
            $popularProducts = DB::table('Products')
                ->selectRaw('id as product_id, name, description, cost, img')
                ->limit(6)
                ->get();
        }

        $homeSlides = DB::table('home_slides')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('glavka', compact('popularProducts', 'homeSlides'));
    }

    public function company(){
        return view('company');
    }

    public function cart(){
        $items = [];
        $total = 0;
        $totalQty = 0;

        if (auth()->check()) {
            $dbItems = DB::table('cart_items as ci')
                ->join('Products as p', 'p.id', '=', 'ci.product_id')
                ->where('ci.user_id', auth()->id())
                ->select('p.id', 'p.name', 'p.description', 'p.img', 'p.cost', 'ci.qty')
                ->get();

            foreach ($dbItems as $row) {
                $subtotal = $row->cost * $row->qty;

                $items[] = [
                    'id' => $row->id,
                    'name' => $row->name,
                    'description' => $row->description,
                    'img' => $row->img,
                    'cost' => $row->cost,
                    'qty' => $row->qty,
                    'subtotal' => $subtotal,
                ];

                $total += $subtotal;
                $totalQty += $row->qty;
            }
        } else {
            $cart = session()->get('cart', []);

            if (!empty($cart)) {
                $products = DB::table('Products')
                    ->whereIn('id', array_keys($cart))
                    ->get()
                    ->keyBy('id');

                foreach ($cart as $id => $qty) {
                    if (!isset($products[$id])) {
                        continue;
                    }

                    $product = $products[$id];
                    $subtotal = $product->cost * $qty;

                    $items[] = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'description' => $product->description,
                        'img' => $product->img,
                        'cost' => $product->cost,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ];

                    $total += $subtotal;
                    $totalQty += $qty;
                }
            }
        }

        return view('cart', compact('items', 'total', 'totalQty'));
    }

    public function addToCart($id){
        $product = DB::table('Products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Товар не найден.');
        }

        if (auth()->check()) {
            $existing = DB::table('cart_items')
                ->where('user_id', auth()->id())
                ->where('product_id', $id)
                ->first();

            if ($existing) {
                DB::table('cart_items')
                    ->where('id', $existing->id)
                    ->update([
                        'qty' => $existing->qty + 1,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('cart_items')->insert([
                    'user_id' => auth()->id(),
                    'product_id' => $id,
                    'qty' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } else {
            $cart = session()->get('cart', []);
            $cart[$id] = ($cart[$id] ?? 0) + 1;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Товар добавлен в корзину.');
    }

    public function decreaseCartItem($id){
        if (auth()->check()) {
            $existing = DB::table('cart_items')
                ->where('user_id', auth()->id())
                ->where('product_id', $id)
                ->first();

            if (!$existing) {
                return redirect()->route('cart');
            }

            if ($existing->qty > 1) {
                DB::table('cart_items')
                    ->where('id', $existing->id)
                    ->update([
                        'qty' => $existing->qty - 1,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('cart_items')->where('id', $existing->id)->delete();
            }
        } else {
            $cart = session()->get('cart', []);

            if (!isset($cart[$id])) {
                return redirect()->route('cart');
            }

            if ($cart[$id] > 1) {
                $cart[$id] = $cart[$id] - 1;
            } else {
                unset($cart[$id]);
            }

            session()->put('cart', $cart);
        }

        return redirect()->route('cart');
    }

    public function removeFromCart($id){
        if (auth()->check()) {
            DB::table('cart_items')
                ->where('user_id', auth()->id())
                ->where('product_id', $id)
                ->delete();
        } else {
            $cart = session()->get('cart', []);

            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }

        return redirect()->route('cart')->with('success', 'Товар удалён из корзины.');
    }

    public function clearCart(){
        if (auth()->check()) {
            DB::table('cart_items')->where('user_id', auth()->id())->delete();
        } else {
            session()->forget('cart');
        }

        return redirect()->route('cart')->with('success', 'Корзина очищена.');
    }

    public function placeOrder(){
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Войдите в аккаунт, чтобы оформить заказ.');
        }

        $cartItems = DB::table('cart_items as ci')
            ->join('Products as p', 'p.id', '=', 'ci.product_id')
            ->where('ci.user_id', auth()->id())
            ->select('p.id', 'p.name', 'p.cost', 'ci.qty')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста. Добавьте товары перед оформлением.');
        }

        $totalQty = 0;
        $totalCost = 0;

        foreach ($cartItems as $item) {
            $totalQty += $item->qty;
            $totalCost += $item->qty * $item->cost;
        }

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => auth()->id(),
            'total_qty' => $totalQty,
            'total_cost' => $totalCost,
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $orderItems = [];
        foreach ($cartItems as $item) {
            $orderItems[] = [
                'order_id' => $orderId,
                'product_id' => $item->id,
                'name' => $item->name,
                'cost' => $item->cost,
                'qty' => $item->qty,
                'subtotal' => $item->qty * $item->cost,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('order_items')->insert($orderItems);
        DB::table('cart_items')->where('user_id', auth()->id())->delete();

        return redirect()->route('cart')->with('success', 'Заказ №' . $orderId . ' успешно оформлен.');
    }
}
