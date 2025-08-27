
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
  @include('navbar') ;
  <div class="container">      
    <h2>Transactions</h2>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">Add Transactions</a>
    </div>
<div class="card shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-2">
        <select name="type" class="form-select">
          <option value="">All</option>
          <option value="income"  @selected(($filters['type']??'')==='income')>Income</option>
          <option value="expense" @selected(($filters['type']??'')==='expense')>Expense</option>
        </select>
      </div>
      <div class="col-md-2"><input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}" placeholder="From Date"></div>
      <div class="col-md-2"><input type="date" name="to"   class="form-control" value="{{ $filters['to'] ?? '' }}"   placeholder="To Date"></div>
      <div class="col-md-3"><input type="text" name="q" class="form-control" value="{{ $filters['q'] ?? '' }}" placeholder="Search title..."></div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-secondary" type="submit">Filter</button>
        <a class="btn btn-outline-dark" href="{{ route('transactions.index') }}">Reset</a>
      </div>
    </form>

    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="p-3 bg-white rounded border">
          <div class="small text-muted">Total Income</div>
          <div class="h4 amount-income">{{ number_format($income,2) }}</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 bg-white rounded border">
          <div class="small text-muted">Total Expense</div>
          <div class="h4 amount-expense">{{ number_format($expense,2) }}</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3 bg-white rounded border">
          <div class="small text-muted">Balance</div>
          <div class="h4 {{ $balance>=0 ? 'amount-income' : 'amount-expense' }}">
            {{ number_format($balance,2) }}
          </div>
        </div>
      </div>
    </div>

    <div class="table-responsive table-scroll">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Date</th>
            <th>Title</th>
            <th>Type</th>
            <th class="text-end">Amount</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $t)
            <tr>
              <td>{{ \Illuminate\Support\Carbon::parse($t->date)->format('d M Y') }}</td>
              <td>
                <div class="fw-semibold">{{ $t->title }}</div>
                @if($t->note)<div class="small text-muted">{{ $t->note }}</div>@endif
              </td>
              <td>
                <span class="badge {{ $t->type==='income' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($t->type) }}</span>
              </td>
              <td class="text-end">
                <span class="{{ $t->type==='income' ? 'amount-income' : 'amount-expense' }}">
                  {{ $t->type==='income' ? '+' : '-' }}{{ number_format($t->amount,2) }}
                </span>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('transactions.edit',$t) }}">Edit</a>
                <form action="{{ route('transactions.destroy',$t) }}" method="post" class="d-inline"
                      onsubmit="return confirm('Delete this item?');">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted">No data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">{{ $transactions->links() }}</div>
  </div>
</div>
</div>
</body>
</html>
