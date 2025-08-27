<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Blog</title>
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@include( 'dasnav');


<div class="container mt-4">

    <h2 class="mb-4">Dashboard</h2>

    {{-- Top Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Products</h5>
                    <h3>{{ $productsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Posts</h5>
                    <h3>{{ $postsCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Transactions</h5>
                    <h3>{{ $transactionsCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Latest Data Tables --}}
    <div class="row">
        {{-- Latest Products --}}
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Latest Products
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @forelse($latestProducts as $product)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $product->name }}
                                <span class="badge bg-secondary">${{ $product->price }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">No products found</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Latest Posts --}}
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    Latest Posts
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @forelse($latestPosts as $post)
                            <li class="list-group-item">{{ $post->tititle }}</li>
                        @empty
                            <li class="list-group-item text-center text-muted">No posts found</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Latest Transactions --}}
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    Latest Transactions
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @forelse($latestTransactions as $txn)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $txn->type }}
                                <span class="badge bg-info">{{ $txn->amount }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">No transactions found</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>
</body>
</html>