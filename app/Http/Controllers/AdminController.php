<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $productsCount = DB::table('Products')->count();
        $slidesCount = DB::table('home_slides')->count();
        $showcaseCount = DB::table('home_showcase_products')->count();
        $ordersCount = DB::table('orders')->count();

        return view('admin.index', compact('productsCount', 'slidesCount', 'showcaseCount', 'ordersCount'));
    }

    public function products()
    {
        $products = DB::table('Products')->orderByDesc('id')->get();

        return view('admin.products', compact('products'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'cost' => ['required', 'integer', 'min:0'],
            'img' => ['required', 'string', 'max:255'],
        ]);

        DB::table('Products')->insert($data);

        return redirect()->route('admin.products.index')->with('success', 'Товар добавлен.');
    }

    public function updateProduct(Request $request, $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'cost' => ['required', 'integer', 'min:0'],
            'img' => ['required', 'string', 'max:255'],
        ]);

        DB::table('Products')->where('id', $id)->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён.');
    }

    public function deleteProduct($id)
    {
        DB::table('Products')->where('id', $id)->delete();

        return redirect()->route('admin.products.index')->with('success', 'Товар удалён.');
    }

    public function slides()
    {
        $slides = DB::table('home_slides')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.slides', compact('slides'));
    }

    public function storeSlide(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::table('home_slides')->insert([
            'title' => $data['title'] ?? null,
            'image' => $data['image'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.slides.index')->with('success', 'Слайд добавлен.');
    }

    public function updateSlide(Request $request, $id)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::table('home_slides')->where('id', $id)->update([
            'title' => $data['title'] ?? null,
            'image' => $data['image'],
            'sort_order' => $data['sort_order'] ?? 0,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.slides.index')->with('success', 'Слайд обновлён.');
    }

    public function deleteSlide($id)
    {
        DB::table('home_slides')->where('id', $id)->delete();

        return redirect()->route('admin.slides.index')->with('success', 'Слайд удалён.');
    }

    public function showcase()
    {
        $showcaseItems = DB::table('home_showcase_products as hsp')
            ->leftJoin('Products as p', 'p.id', '=', 'hsp.product_id')
            ->select('hsp.*')
            ->selectRaw('p.name as linked_product_name')
            ->orderBy('hsp.sort_order')
            ->orderBy('hsp.id')
            ->get();

        return view('admin.showcase', compact('showcaseItems'));
    }

    public function storeShowcaseItem(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:Products,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'cost' => ['nullable', 'integer', 'min:0'],
            'img' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::table('home_showcase_products')->insert([
            'product_id' => $data['product_id'] ?? null,
            'name' => $data['name'] ?? null,
            'description' => $data['description'] ?? null,
            'cost' => $data['cost'] ?? null,
            'img' => $data['img'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.showcase.index')->with('success', 'Карточка витрины добавлена.');
    }

    public function updateShowcaseItem(Request $request, $id)
    {
        $data = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:Products,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'cost' => ['nullable', 'integer', 'min:0'],
            'img' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::table('home_showcase_products')->where('id', $id)->update([
            'product_id' => $data['product_id'] ?? null,
            'name' => $data['name'] ?? null,
            'description' => $data['description'] ?? null,
            'cost' => $data['cost'] ?? null,
            'img' => $data['img'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.showcase.index')->with('success', 'Карточка витрины обновлена.');
    }

    public function deleteShowcaseItem($id)
    {
        DB::table('home_showcase_products')->where('id', $id)->delete();

        return redirect()->route('admin.showcase.index')->with('success', 'Карточка витрины удалена.');
    }

    public function orders()
    {
        $orders = DB::table('orders as o')
            ->leftJoin('users as u', 'u.id', '=', 'o.user_id')
            ->select('o.*', 'u.name', 'u.surname', 'u.login')
            ->orderByDesc('o.id')
            ->get();

        return view('admin.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $order = DB::table('orders as o')
            ->leftJoin('users as u', 'u.id', '=', 'o.user_id')
            ->select('o.*', 'u.name', 'u.surname', 'u.login')
            ->where('o.id', $id)
            ->first();

        if (!$order) {
            abort(404);
        }

        $items = DB::table('order_items')->where('order_id', $id)->get();

        return view('admin.order_show', compact('order', 'items'));
    }

    public function deleteOrder($id)
    {
        DB::table('order_items')->where('order_id', $id)->delete();
        DB::table('orders')->where('id', $id)->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Заказ удалён.');
    }
}
