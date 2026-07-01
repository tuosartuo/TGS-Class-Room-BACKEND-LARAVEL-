@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">

        <h3>Data Kategori</h3>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            Tambah Kategori
        </a>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">

        <thead>

            <tr>

                <th width="70">No</th>

                <th>Nama Kategori</th>

                <th width="180">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($categories as $item)
                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->nama_kategori }}</td>

                    <td>

                        <a href="{{ route('categories.edit', $item->id) }}" class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="{{ route('categories.destroy', $item->id) }}" method="POST" class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3" class="text-center">

                        Tidak ada data.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

    {{ $categories->links() }}
@endsection
