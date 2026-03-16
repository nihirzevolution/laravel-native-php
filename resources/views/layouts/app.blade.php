<!DOCTYPE html>
<html>

<head>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="/">Credit Ledger</a>

            <a href="/shops" class="btn btn-light">Shops</a>
            <a href="/products" class="btn btn-light">Products</a>
            <a href="/purchases" class="btn btn-light">Purchases</a>

        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

</body>

</html>
