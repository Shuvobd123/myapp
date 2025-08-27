<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Cash Manager')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .amount-income{ color:#198754; font-weight:600; }  /* green */
    .amount-expense{ color:#dc3545; font-weight:600; } /* red */
    .table-scroll{ max-height: 60vh; overflow: auto; }
  </style>
</head>
<body class="bg-light">
  @include( ' navbar   ')  ;
 


  
  
  
<nav class="navbar navbar-expand-lg bg-white border-bottom mb-3">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('transactions.index') }}">Cash Manager</a>
    <a class="btn btn-primary" href="{{ route('transactions.index') }}"> Show Transactions</a>
  </div>
</nav>
<div>

<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="mb-3">Add Transaction</h5>
    <form action="{{ route('transactions.store') }}" method="post">
      @include('transactions._form')
    </form>
  </div>
</div>
</body>
</html>
