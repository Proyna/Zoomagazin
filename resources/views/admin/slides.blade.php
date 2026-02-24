@extends('layouts.app')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Слайды главной</h1>
            <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary btn-sm">Назад в админку</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4">
            <div class="card-header">Добавить слайд</div>
            <div class="card-body">
                <form action="{{ route('admin.slides.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label class="form-label">Заголовок</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Путь к картинке</label>
                        <input type="text" name="image" class="form-control" placeholder="assets/img/image.jpg" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Порядок</label>
                        <input type="number" name="sort_order" class="form-control" value="0" min="0">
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
                        <th>Заголовок</th>
                        <th>Картинка</th>
                        <th>Порядок</th>
                        <th class="text-end">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($slides as $slide)
                        <tr>
                            <form action="{{ route('admin.slides.update', $slide->id) }}" method="POST">
                                @csrf
                                <td>{{ $slide->id }}</td>
                                <td><input type="text" name="title" class="form-control form-control-sm" value="{{ $slide->title }}"></td>
                                <td><input type="text" name="image" class="form-control form-control-sm" value="{{ $slide->image }}" required></td>
                                <td><input type="number" name="sort_order" class="form-control form-control-sm" value="{{ $slide->sort_order }}" min="0"></td>
                                <td class="text-end">
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Обновить</button>
                            </form>
                                    <form action="{{ route('admin.slides.delete', $slide->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Удалить этот слайд?')">Удалить</button>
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
