@extends('layouts.app')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Товары</h1>
            <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary btn-sm">Назад в админку</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4">
            <div class="card-header">Добавить товар</div>
            <div class="card-body">
                <form action="{{ route('admin.products.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label">Название</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Цена</label>
                        <input type="number" name="cost" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Путь к картинке</label>
                        <input type="text" name="img" class="form-control" placeholder="assets/img/image.jpg" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Описание</label>
                        <input type="text" name="description" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Добавить</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Картинка</th>
                        <th>Описание</th>
                        <th class="text-end">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                                @csrf
                                <td>{{ $product->id }}</td>
                                <td><input type="text" name="name" class="form-control form-control-sm" value="{{ $product->name }}" required></td>
                                <td><input type="number" name="cost" class="form-control form-control-sm" value="{{ $product->cost }}" min="0" required></td>
                                <td><input type="text" name="img" class="form-control form-control-sm" value="{{ $product->img }}" required></td>
                                <td><input type="text" name="description" class="form-control form-control-sm" value="{{ $product->description }}" required></td>
                                <td class="text-end">
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Обновить</button>
                            </form>
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Удалить этот товар?')">Удалить</button>
                                    </form>
                                </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
