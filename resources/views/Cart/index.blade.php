<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>@yield('title','E-Shop')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('products.index') }}">E-Shop</a>
    <a class="btn btn-outline-light" href="{{ route('cart.index') }}">Cart</a>
  </div>
</nav>
<h4>Your Cart</h4>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th>
    </tr>
  </thead>
  <tbody>
    @forelse($carts as $item)
      <tr>
        <td>{{ $item->product->name }}</td>
        <td>${{ number_format($item->product->price,2) }}</td>
        <td>{{ $item->quantity }}</td>
        <td>${{ number_format($item->product->price * $item->quantity,2) }}</td>
        <td>
          <form action="{{ route('cart.remove',$item) }}" method="post">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Remove</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center">No items in cart</td></tr>
    @endforelse
  </tbody>
</table>
<div class="text-end"><h5>Total: ${{ number_format($total,2) }}</h5></div>
</body>
</html>
