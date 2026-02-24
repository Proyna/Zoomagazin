@extends('layouts.app')

@section('content')
<div class="container py-4 py-lg-5">
    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">Личный кабинет</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('home.profile.update') }}" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label">Имя</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Фамилия</label>
                            <input type="text" name="surname" class="form-control @error('surname') is-invalid @enderror" value="{{ old('surname', $user->surname) }}" required>
                            @error('surname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Отчество</label>
                            <input type="text" name="patronymic" class="form-control @error('patronymic') is-invalid @enderror" value="{{ old('patronymic', $user->patronymic) }}">
                            @error('patronymic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Логин</label>
                            <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" value="{{ old('login', $user->login) }}" required>
                            @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Сохранить профиль</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">Мои заказы</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Состав заказа</th>
                                <th class="text-center">Товаров</th>
                                <th class="text-end">Сумма</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($orders as $order)
                                @php
                                    $orderItems = $orderItemsByOrder->get($order->id, collect());
                                @endphp
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>
                                        @if($orderItems->isNotEmpty())
                                            {{ $orderItems->map(function ($item) { return $item->name . ' × ' . $item->qty; })->implode(', ') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $order->total_qty }}</td>
                                    <td class="text-end">{{ number_format($order->total_cost, 0, ',', ' ') }} ₽</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">Заказов пока нет.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
