@extends('layouts.app')

@section('content')
    <h3>Tambah Kategori</h3>

    <form action="{{ route('categories.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label>Nama Kategori</label>

            <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori') }}">

            @error('nama_kategori')
                <small class="text-danger">

                    {{ $message }}

                </small>
            @enderror

        </div>

        <button class="btn btn-primary">

            Simpan

        </button>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">

            Kembali

        </a>

    </form>
@endsection
