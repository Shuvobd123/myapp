@csrf
<div class="row g-3">
  <div class="col-md-3">
    <label class="form-label">Type</label>
    <select name="type" class="form-select" required>
      @php $v = old('type', $transaction->type ?? 'income'); @endphp
      <option value="income"  @selected($v==='income')>Income</option>
      <option value="expense" @selected($v==='expense')>Expense</option>
    </select>
  </div>
  <div class="col-md-5">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $transaction->title ?? '') }}" required>
  </div>
  <div class="col-md-2">
    <label class="form-label">Amount</label>
    <input type="number" step="0.01" min="0.01" name="amount" class="form-control"
           value="{{ old('amount', $transaction->amount ?? '') }}" required>
  </div>
  <div class="col-md-2">
    <label class="form-label">Date</label>
    <input type="date" name="date" class="form-control" value="{{ old('date', isset($transaction)?$transaction->date:now()->toDateString()) }}" required>
  </div>
  <div class="col-12">
    <label class="form-label">Note</label>
    <textarea name="note" rows="3" class="form-control">{{ old('note', $transaction->note ?? '') }}</textarea>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary">Save</button>
    <a class="btn btn-secondary" href="{{ route('transactions.index') }}">Back</a>
  </div>
</div>

@if ($errors->any())
  <div class="alert alert-danger mt-3">
    <ul class="mb-0">
      @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
    </ul>
  </div>
@endif
