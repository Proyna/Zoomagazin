<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();

        $orders = DB::table('orders')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $orderIds = $orders->pluck('id');

        $orderItemsByOrder = $orderIds->isEmpty()
            ? collect()
            : DB::table('order_items')
                ->whereIn('order_id', $orderIds)
                ->orderBy('id')
                ->get()
                ->groupBy('order_id');

        return view('home', compact('user', 'orders', 'orderItemsByOrder'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'patronymic' => ['nullable', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'unique:users,login,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        DB::table('users')->where('id', $user->id)->update([
            'name' => $data['name'],
            'surname' => $data['surname'],
            'patronymic' => $data['patronymic'] ?? null,
            'login' => $data['login'],
            'email' => $data['email'],
            'updated_at' => now(),
        ]);

        return redirect()->route('home')->with('status', 'Профиль обновлён.');
    }
}
