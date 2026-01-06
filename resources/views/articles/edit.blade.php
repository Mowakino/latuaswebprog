@extends('layouts.main')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0 fw-bold">Edit Berita: {{ $article->title }}</h5>
            </div>
            <div class="card-body">
                <form action="/articles/{{ $article->id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Berita</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($all_categories as $cat)
                                <option value="{{ $cat->id }}" {{ $article->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ganti Gambar (Kosongkan jika tidak ingin diubah)</label>
                        <div class="mb-2">
                            <small class="text-muted">Gambar saat ini:</small><br>
                            <img src="{{ asset('images/' . $article->image) }}" width="150" class="img-thumbnail mt-1">
                        </div>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Format: JPG, PNG, JPEG (Max 2MB)</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Isi Berita</label>
                        <textarea name="description" rows="10" class="form-control" required>{{ old('description', $article->description) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/article/{{ $article->id }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
