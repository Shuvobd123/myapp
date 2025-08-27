<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\post;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $postsCount = post::count();
        $transactionsCount = Transaction::count();

        $latestProducts = Product::latest()->take(5)->get();
        $latestPosts = post::latest()->take(5)->get();
        $latestTransactions = Transaction::latest()->take(5)->get();

        return view('dashboard2', compact(
            'productsCount', 'postsCount', 'transactionsCount',
            'latestProducts', 'latestPosts', 'latestTransactions'
        ));
    }
}
