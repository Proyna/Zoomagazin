@extends('layouts.app')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Заказ #{{ $order->id }}</h1>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">Назад к заказам</a>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div><strong>Пользователь:</strong> {{ trim(($order->surname ?? '') . ' ' . ($order->name ?? '')) ?: 'Пользователь' }}</div>
                <div><strong>Логин:</strong> {{ $order->login ?? '-' }}</div>
                <div><strong>Итого:</strong> {{ number_format($order->total_cost, 0, ',', ' ') }} ₽ ({{ $order->total_qty }} шт.)</div>
                <div><strong>Дата:</strong> {{ $order->created_at }}</div>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Товар</th>
                        <th class="text-center">Кол-во</th>
                        <th class="text-end">Цена</th>
                        <th class="text-end">Сумма</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td class="text-center">{{ $item->qty }}</td>
                            <td class="text-end">{{ number_format($item->cost, 0, ',', ' ') }} ₽</td>
                            <td class="text-end">{{ number_format($item->subtotal, 0, ',', ' ') }} ₽</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
