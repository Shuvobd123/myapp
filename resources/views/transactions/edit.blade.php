@include( ' navbar   ')  ;
<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="mb-3">Edit Transaction</h5>
    <form action="{{ route('transactions.update',$transaction) }}" method="post">
      @method('PUT')
      @include('transactions._form', ['transaction'=>$transaction])
    </form>
  </div>
</div>

