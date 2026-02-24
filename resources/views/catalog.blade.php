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
            <h1 class="h2 mb-0">Каталог товаров</h1>
        </div>

        <div class="row g-4">
            @forelse($array as $a)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card h-100 shadow-sm">
                        @php
                            $imgPath = ltrim($a->img, '/');
                            $imgPath = str_starts_with($imgPath, 'public/') ? $imgPath : 'public/' . $imgPath;
                        @endphp
                        <img src="{{ asset($imgPath) }}" class="card-img-top" alt="{{ $a->name }}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2">{{ $a->name }}</h5>
                            <p class="card-text text-muted mb-3">{{ $a->description }}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fw-bold">{{ number_format($a->cost, 0, ',', ' ') }} ₽</span>
                                <form action="{{ route('cart.add', $a->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">В корзину</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Товары пока не добавлены.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
