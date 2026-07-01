@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Produk</h3>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            Tambah Produk
        </a>
    </div>

    <form method="GET" class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
    </form>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        @foreach ($products as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ $p->category->nama_kategori }}</td>
                <td>{{ $p->harga }}</td>
                <td>{{ $p->stok }}</td>
                <td>
                    @if ($p->gambar)
                        <img src="{{ asset('uploads/' . $p->gambar) }}" width="60">
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach

    </table>

    {{ $products->links() }}
@endsection
