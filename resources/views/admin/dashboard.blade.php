<div>
    <!-- Life is available only in the present moment. - Thich Nhat Hanh -->
</div>
@extends('layouts.main')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white shadow">
            <div class="card-body text-center">
                <h5>Total Artikel</h5>
                <h1 class="display-4">{{ $countArticles }}</h1>
                <a href="/admin/articles" class="text-white text-decoration-none">Kelola Berita &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body text-center">
                <h5>Total Kategori</h5>
                <h1 class="display-4">{{ $countCategories }}</h1>
                <a href="#" class="text-white text-decoration-none">Kelola Kategori &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body text-center">
                <h5>Total Pembaca</h5>
                <h1 class="display-4">{{ $countUsers }}</h1>

                <p>User Terdaftar</p>
                <a href="{{ route('admin.users') }}" class="text-dark fw-bold text-decoration-none">Lihat Semua User &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
