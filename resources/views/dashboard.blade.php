@extends('layouts.app')

@section('content')

<h3>Dashboard</h3>

<div class="row">
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Total Kategori</h5>
            <h2>{{ \App\Models\Category::count() }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h5>Total Produk</h5>
            <h2>{{ \App\Models\Product::count() }}</h2>
        </div>
    </div>
</div>

@endsection