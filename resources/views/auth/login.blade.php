@extends('layouts.main')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">

        @if(session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session()->has('loginError'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('loginError') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Login E-Koran</h3>
                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login Sekarang</button>
                </form>
                <div class="mt-3 text-center">
                    <small>Belum punya akun? <a href="/register">Daftar</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
