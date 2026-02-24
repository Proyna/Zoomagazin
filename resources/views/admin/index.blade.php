@extends('layouts.app')

@section('content')
    <div class="container py-4 py-lg-5">
        <h1 class="h2 mb-4">Админ-панель</h1>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted">Товары</div>
                        <div class="display-6">{{ $productsCount }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted">Слайды</div>
                        <div class="display-6">{{ $slidesCount }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted">Витрина главной</div>
                        <div class="display-6">{{ $showcaseCount }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted">Заказы</div>
                        <div class="display-6">{{ $ordersCount }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Управление товарами</a>
            <a href="{{ route('admin.slides.index') }}" class="btn btn-outline-primary">Управление слайдами</a>
            <a href="{{ route('admin.showcase.index') }}" class="btn btn-outline-primary">Витрина главной</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Список заказов</a>
        </div>
    </div>
@endsection
