@extends('layouts.app')
@section('content')
    <div class="container py-4 py-lg-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <section class="row align-items-center g-4 mb-5">
            <div class="col-lg-6">
                <h1 class="display-6 fw-bold mb-3">Зоомагазин для заботливых хозяев</h1>
                <p class="lead mb-4">Корма, лакомства и аксессуары для кошек, собак, птиц и грызунов. Подберём товары под возраст и потребности вашего питомца.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#catalog" class="btn btn-primary">Смотреть каталог</a>
                    <a href="#contacts" class="btn btn-outline-primary">Связаться с нами</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div id="carouselExampleIndicators" class="carousel slide">
                    @php
                        $slides = ($homeSlides ?? collect())->where('is_active', 1)->values();
                    @endphp

                    @if($slides->count() > 0)
                        <div class="carousel-indicators">
                            @foreach($slides as $index => $slide)
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" {{ $index === 0 ? 'aria-current=true' : '' }} aria-label="Slide {{ $index + 1 }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner rounded overflow-hidden">
                            @foreach($slides as $index => $slide)
                                @php
                                    $imgPath = ltrim($slide->image, '/');
                                    $imgPath = str_starts_with($imgPath, 'public/') ? $imgPath : 'public/' . $imgPath;
                                @endphp
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset($imgPath) }}" class="d-block w-100" alt="{{ $slide->title ?: 'Слайд ' . ($index + 1) }}">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner rounded overflow-hidden">
                            <div class="carousel-item active">
                                <img src="{{ asset('public/assets/img/images.jfif') }}" class="d-block w-100" alt="Корм для питомцев">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('public/assets/img/images (1).jfif') }}" class="d-block w-100" alt="Товары для животных">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('public/assets/img/MAT_7255792_PCE_LV.avif') }}" class="d-block w-100" alt="Ассортимент зоомагазина">
                            </div>
                        </div>
                    @endif
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>

        <section id="catalog" class="mb-5">
            <div class="mb-3">
                <h2 class="h2 mb-0">Популярные товары</h2>
            </div>
            <div class="row g-3">
                @forelse($popularProducts as $product)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100">
                            @php
                                $imgPath = str_replace('\\', '/', (string) $product->img);
                                $imgPath = ltrim($imgPath, '/');

                                if ($imgPath !== '' && !str_contains($imgPath, '/')) {
                                    $imgPath = 'assets/img/' . $imgPath;
                                }

                                if (!str_starts_with($imgPath, 'public/')) {
                                    $imgPath = 'public/' . $imgPath;
                                }
                            @endphp
                            <img src="{{ asset($imgPath) }}" class="card-img-top" alt="{{ $product->name }}">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ $product->description }}</p>
                                    <div class="mt-auto">
                                        <div class="fw-bold mb-3">
                                            @if(!is_null($product->cost))
                                                {{ number_format((int)$product->cost, 0, '.', ' ') }} ₽
                                            @else
                                                Цена по запросу
                                            @endif
                                        </div>
                                        @if(!is_null($product->product_id))
                                            <form action="{{ route('cart.add', $product->product_id) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">В корзину</button>
                                            </form>
                                        @endif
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
        </section>

        <section class="mb-5">
            <h2 class="h2 mb-3">Почему выбирают нас</h2>
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Широкий выбор</h5>
                            <p class="card-text mb-0">Корма, игрушки, витамины и всё необходимое для ваших питомцев.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Быстрая доставка</h5>
                            <p class="card-text mb-0">Доставляем по городу в удобный интервал времени без лишнего ожидания.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Выгодные цены</h5>
                            <p class="card-text mb-0">Постоянные акции, наборы со скидкой и бонусы для постоянных клиентов.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Помощь с выбором</h5>
                            <p class="card-text mb-0">Подскажем корм и уход под породу, возраст и особенности питомца.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contacts">
            <h2 class="h2 mb-3">Где мы находимся</h2>
            <div class="row g-3 align-items-stretch">
                <div class="col-lg-7">
                    <img class="img-fluid rounded w-100 h-100" src="{{ asset('public/assets/img/map-location.png') }}" alt="Карта проезда">
                </div>
                <div class="col-lg-5">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h4 mb-3">Контакты</h3>
                            <p class="mb-2"><strong>Телефон:</strong> +7 (999) 999-99-99</p>
                            <p class="mb-2"><strong>Адрес:</strong> г. Ваш город, ул. Примерная, 10</p>
                            <p class="mb-2"><strong>Время работы:</strong> ежедневно, 09:00–21:00</p>
                            <p class="mb-0"><strong>Email:</strong> info@zooshop.local</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>




@endsection
