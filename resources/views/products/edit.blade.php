@extends('layouts.app')

@section('content')
    <h3>Edit Produk</h3>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <select name="category_id" class="form-control mb-2">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected($product->category_id == $c->id)>
                    {{ $c->nama_kategori }}
                </option>
            @endforeach
        </select>

        <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" class="form-control mb-2">

        <input type="number" name="harga" value="{{ $product->harga }}" class="form-control mb-2">

        <input type="number" name="stok" value="{{ $product->stok }}" class="form-control mb-2">

        <input type="file" name="gambar" class="form-control mb-2">

        @if ($product->gambar)
            <img src="{{ asset('uploads/' . $product->gambar) }}" width="80">
        @endif

        <button class="btn btn-success mt-2">Update</button>
    </form>
@endsection
