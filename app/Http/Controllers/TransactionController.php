<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'type' => $request->query('type'),
            'from' => $request->query('from'),
            'to'   => $request->query('to'),
            'q'    => $request->query('q'),
        ];

        $transactions = Transaction::query()
            ->ofType($filters['type'])
            ->betweenDates($filters['from'], $filters['to'])
            ->search($filters['q'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Summary
        $summaryQuery = Transaction::query()
            ->ofType($filters['type'])
            ->betweenDates($filters['from'], $filters['to'])
            ->search($filters['q']);

        $income  = (clone $summaryQuery)->where('type','income')->sum('amount');
        $expense = (clone $summaryQuery)->where('type','expense')->sum('amount');
        $balance = $income - $expense;

        return view('transactions.index', compact('transactions','filters','income','expense','balance'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'   => ['required','in:income,expense'],
            'title'  => ['required','string','max:255'],
            'amount' => ['required','numeric','min:0.01'],
            'date'   => ['required','date'],
            'note'   => ['nullable','string','max:2000'],
        ]);
        Transaction::create($data);
        return redirect()->route('transactions.index')->with('success','Saved!');
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'type'   => ['required','in:income,expense'],
            'title'  => ['required','string','max:255'],
            'amount' => ['required','numeric','min:0.01'],
            'date'   => ['required','date'],
            'note'   => ['nullable','string','max:2000'],
        ]);
        $transaction->update($data);
        return redirect()->route('transactions.index')->with('success','Updated!');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return back()->with('success','Deleted!');
    }
}

