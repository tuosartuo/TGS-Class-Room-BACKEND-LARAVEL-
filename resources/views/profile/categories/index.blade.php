@extends('layouts.app')

@section('content')
    <h3>Kategori</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <div class="input-group">
            <input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori">
            <button class="btn btn-primary">Tambah</button>
        </div>
        @error('nama_kategori')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </form>

    <table class="table mt-3">
        <tr>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        @foreach ($categories as $c)
            <tr>
                <td>{{ $c->nama_kategori }}</td>
                <td>
                    <form method="POST" action="{{ route('categories.destroy', $c->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    {{ $categories->links() }}
@endsection
