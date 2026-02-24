@extends('layouts.app')

@section('content')
    <div class="container py-4 py-lg-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Заказы</h1>
            <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary btn-sm">Назад в админку</a>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Логин</th>
                        <th>Товаров</th>
                        <th>Сумма</th>
                        <th>Дата</th>
                        <th class="text-end">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ trim(($order->surname ?? '') . ' ' . ($order->name ?? '')) ?: 'Пользователь' }}</td>
                            <td>{{ $order->login ?? '-' }}</td>
                            <td>{{ $order->total_qty }}</td>
                            <td>{{ number_format($order->total_cost, 0, ',', ' ') }} ₽</td>
                            <td>{{ $order->created_at }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-outline-primary btn-sm">Открыть</a>
                                <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Удалить заказ #{{ $order->id }}?')">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Заказов пока нет.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
