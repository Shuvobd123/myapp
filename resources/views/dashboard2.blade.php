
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




@include( ' navbar ' )  ;



<div class="container mt-4"   style="background-color: #f8f9fa;
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 20px 20px;"    >

    <h2 class="mb-4">Dashboard</h2>

    {{-- Top Grid Cards --}}
    <div class="row g-3 mb-4 "  style="background-color: #f8f9fa;
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 20px 20px;"   ">
        {{-- Products --}}
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-box-seam display-5 text-primary"></i>
                    <h6 class="mt-2">Products</h6>
                    <h4>{{ $productsCount }}</h4>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('products.index') }}" class="  btn btn-primary  ">View</a>
                </div>
            </div>
        </div>

        {{-- Posts --}}
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-file-earmark-text display-5 text-success"></i>
                    <h6 class="mt-2">Posts</h6>
                    <h4>{{ $postsCount }}</h4>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('posts.index') }}" class="  btn btn-primary    ">View</a>
                </div>
            </div>
        </div>

        {{-- Transactions --}}
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-cash-coin display-5 text-warning"></i>
                    <h6 class="mt-2">Transactions</h6>
                    <h4>{{ $transactionsCount }}</h4>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('transactions.index') }}" class=" btn btn-primary   ">View</a>
                </div>
            </div>
        </div>

        {{-- Users (example) --}}
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-people-fill display-5 text-danger"></i>
                    <h6 class="mt-2">Users</h6>
                    <h4>{{ $usersCount ?? 0 }}</h4>
                </div>
                <div class="card-footer bg-light">
                    <a href="#" class=" btn btn-primary  ">View</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Latest Items Section --}}
    <div class="row g-3">
        {{-- Latest Products --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-box-seam"></i> Latest Products
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($latestProducts as $product)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $product->name }}</span>
                            <span class="badge bg-secondary">${{ $product->price }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">No products</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Latest Posts --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-file-earmark-text"></i> Latest Posts
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($latestPosts as $post)
                        <li class="list-group-item">{{ $post->tititle }}</li>
                    @empty
                        <li class="list-group-item text-center text-muted">No posts</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Latest Transactions --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-warning text-dark">
                    <i class="bi bi-cash-coin"></i> Latest Transactions
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($latestTransactions as $txn)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ ucfirst($txn->type) }}</span>
                            <span class="badge bg-info">{{ $txn->amount }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">No transactions</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

</div>






<div class="container mt-5 text-center">

    <h2>💡 Random Advice</h2>

    <div class="card mt-4 shadow-sm p-4" id="advice-card">
        <p id="advice-text" class="fs-5">Loading advice...</p>
        <button class="btn btn-primary mt-3" onclick="fetchAdvice()">Get New Advice</button>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
function fetchAdvice() {
    const url = 'https://api.adviceslip.com/advice?timestamp=' + new Date().getTime();

    axios.get(url)
        .then(function(response){
            // JSON parsing workaround
            let data = response.data;
            if (typeof data === 'string') {
                data = JSON.parse(data);
            }
            const slip = data.slip;
            document.getElementById('advice-text').innerText = slip.advice;
        })
        .catch(function(error){
            console.log(error);
            document.getElementById('advice-text').innerText = "Could not load advice. Try again!";
        });
}

// Initial fetch
fetchAdvice();
</script>











</body>
</html>
