@extends('layouts.main')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="fw-bold border-bottom pb-2">Berita Terbaru</h2>
    </div>
</div>

<div class="row">
    @foreach($articles as $article)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="https://via.placeholder.com/600x400?text=E-Koran+News" class="card-img-top" alt="{{ $article->title }}">

            <div class="card-body">
                <span class="badge bg-info text-dark mb-2">{{ $article->category->name }}</span>

                <h5 class="card-title fw-bold text-dark">
                    {{ Str::limit($article->title, 50) }}
                </h5>

                <p class="card-text text-muted small">
                    {{ Str::limit($article->description, 100) }}
                </p>
            </div>

            <div class="card-footer bg-white border-0 pb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Oleh: {{ $article->user->name }}</small>
                    <a href="/article/{{ $article->id }}" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
