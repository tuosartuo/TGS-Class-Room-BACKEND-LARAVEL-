<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Backend Laravel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('dashboard') }}">
                Backend Laravel
            </a>

            <div>

                <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm">
                    Kategori
                </a>

                <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
                    Produk
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf

                    <button class="btn btn-danger btn-sm">
                        Logout
                    </button>

                </form>

            </div>

        </div>
    </nav>

    <div class="container mt-4">

        @yield('content')

    </div>

</body>

</html>
