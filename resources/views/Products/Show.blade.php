<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','E-Shop')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('products.index') }}">E-Shop</a>
    
  </div>
</nav>
<div>


<div class="container mt-4">
    <h2>Product Details</h2>

    <div class="card shadow p-4">
        <h4>{{ $product->name }}</h4>
        <p><strong>Description:</strong> {{ $product->description ?? 'N/A' }}</p>
        <p><strong>Price:</strong> ${{ $product->price }}</p>
        <p><strong>Stock:</strong> {{ $product->stock }}</p>
    </div>

    <div class="mt-3">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
    </div>
</div>

</div>

</body>
</html>