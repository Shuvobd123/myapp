<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() {
        $carts = Cart::with('product')->get();
        $total = $carts->sum(fn($c)=>$c->product->price * $c->quantity);
        return view('cart.index', compact('carts','total'));
    }

    public function add(Product $product) {
        $cart = Cart::where('product_id',$product->id)->first();
        if($cart){
            $cart->increment('quantity');
        } else {
            Cart::create(['product_id'=>$product->id,'quantity'=>1]);
        }
        return back()->with('success','Product added to cart!');
    }

    public function remove(Cart $cart) {
        $cart->delete();
        return back()->with('success','Removed from cart!');
    }
}
