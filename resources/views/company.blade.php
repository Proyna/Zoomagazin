@extends('layouts.app')

@section('content')
    <div class="container py-4 py-lg-5">
        <section class="row g-4 align-items-center mb-5">
            <div class="col-lg-7">
                <h1 class="display-6 fw-bold mb-3">О нашей компании</h1>
                <p class="lead mb-3">Мы развиваем зоомагазин, где удобно покупать всё необходимое для питомцев в одном месте: от базового корма до ухода и полезных аксессуаров.</p>
                <p class="mb-4">Наша команда консультирует по выбору с учётом возраста, породы и особенностей животных. Мы делаем акцент на понятный сервис, честные цены и качественные товары.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти в каталог</a>
                    <a href="#contacts" class="btn btn-outline-primary">Наши контакты</a>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="public/assets/img/cat-icon_609277-3779.avif" class="img-fluid rounded w-100" alt="Зоомагазин">
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h3 mb-3">Чем мы полезны клиентам</h2>
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5 card-title">Подбор по потребностям</h3>
                            <p class="card-text mb-0">Помогаем подобрать рацион и товары под конкретного питомца.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5 card-title">Проверенные бренды</h3>
                            <p class="card-text mb-0">Работаем с популярными и надёжными производителями зоотоваров.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5 card-title">Удобный самовывоз</h3>
                            <p class="card-text mb-0">Можно быстро забрать заказ из точки выдачи в удобное время.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5 card-title">Сервис и поддержка</h3>
                            <p class="card-text mb-0">Отвечаем на вопросы по товарам и сопровождаем после покупки.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h3 mb-3">Наш подход</h2>
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5">Миссия</h3>
                            <p class="mb-0">Сделать качественные товары для животных доступными и понятными каждому владельцу питомца.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5">Ценности</h3>
                            <p class="mb-0">Забота о животных, честная коммуникация с клиентом и внимательное отношение к качеству ассортимента.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contacts">
            <h2 class="h3 mb-3">Контакты</h2>
            <div class="row g-3 align-items-stretch">
                <div class="col-lg-6">
                    <img class="img-fluid rounded w-100 h-100" src="public/assets/img/map-location.png" alt="Карта">
                </div>
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <p class="mb-2"><strong>Телефон:</strong> +7 (999) 999-99-99</p>
                            <p class="mb-2"><strong>Email:</strong> info@zooshop.local</p>
                            <p class="mb-2"><strong>Адрес:</strong> г. Ваш город, ул. Примерная, 10</p>
                            <p class="mb-0"><strong>График:</strong> ежедневно с 09:00 до 21:00</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
