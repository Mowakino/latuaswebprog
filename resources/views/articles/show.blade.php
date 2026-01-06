@extends('layouts.main')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active">{{ $article->category->name }}</li>
            </ol>
        </nav>

        <h1 class="fw-bold">{{ $article->title }}</h1>
        <p class="text-muted">Ditulis oleh <strong>{{ $article->user->name }}</strong> | {{ $article->created_at->diffForHumans() }}</p>

        <img src="{{ asset('images/' . $article->image) }}" class="img-fluid rounded mb-4" style="width: 100%; max-height: 400px; object-fit: cover;">

        <div class="article-content fs-5" style="line-height: 1.8;">
            {!! nl2br(e($article->description)) !!}
        </div>

        <hr class="my-5">

        <div class="d-flex gap-2">
            @auth
                @if(Auth::user()->role === 'admin' || Auth::id() === $article->user_id)
                    <a href="/articles/{{ $article->id }}/edit" class="btn btn-warning">Edit Berita</a>

                    <form action="/articles/{{ $article->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Berita</button>
                    </form>
                @endif
            @endauth
            <a href="/" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
