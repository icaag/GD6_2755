@extends('layouts.main')

@section('title', 'Ganti Kata Sandi')

@section('content')

<h1 class="mb-4">Ganti Kata Sandi</h1>

<div class="card">
    <div class="card-body">

        <form action="{{ route('akun.password.update') }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="current_password" class="form-label">
                    Kata Sandi Saat Ini
                </label>

                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    class="form-control @error('current_password') is-invalid @enderror"
                    required
                >

                @error('current_password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    Kata Sandi Baru
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                >

                <div class="form-text">
                    Minimal 8 karakter.
                </div>

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Kata Sandi Baru
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Kata Sandi
            </button>

            <a href="{{ route('pesanan.index') }}"
               class="btn btn-outline-secondary">
                Batal
            </a>

        </form>

    </div>
</div>

@endsection