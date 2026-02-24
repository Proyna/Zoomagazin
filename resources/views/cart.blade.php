@extends('layouts.app')

@section('content')
    <div class="container py-4 py-lg-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Корзина</h1>
            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary btn-sm">Вернуться в каталог</a>
        </div>

        @if(empty($items))
            <div class="alert alert-info">Корзина пока пустая.</div>
        @else
            <div class="card mb-3">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                        <tr>
                            <th>Товар</th>
                            <th class="text-center">Количество</th>
                            <th class="text-end">Цена</th>
                            <th class="text-end">Сумма</th>
                            <th class="text-end">Действие</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @php
                                            $imgPath = ltrim($item['img'], '/');
                                            $imgPath = str_starts_with($imgPath, 'public/') ? $imgPath : 'public/' . $imgPath;
                                        @endphp
                                        <img src="{{ asset($imgPath) }}" alt="{{ $item['name'] }}" style="width: 64px; height: 64px; object-fit: cover;" class="rounded">
                                        <div>
                                            <div class="fw-semibold">{{ $item['name'] }}</div>
                                            <small class="text-muted">{{ $item['description'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <form action="{{ route('cart.decrease', $item['id']) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">-</button>
                                        </form>
                                        <span class="fw-semibold" style="min-width: 24px;">{{ $item['qty'] }}</span>
                                        <form action="{{ route('cart.add', $item['id']) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">+</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="text-end">{{ number_format($item['cost'], 0, ',', ' ') }} ₽</td>
                                <td class="text-end fw-semibold">{{ number_format($item['subtotal'], 0, ',', ' ') }} ₽</td>
                                <td class="text-end">
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div><strong>Товаров:</strong> {{ $totalQty }}</div>
                    <div class="h5 mb-0"><strong>Итого:</strong> {{ number_format($total, 0, ',', ' ') }} ₽</div>
                </div>
                <div class="d-flex gap-2">
                    <form action="{{ route('cart.order') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Заказать</button>
                    </form>
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Удалить все товары</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
