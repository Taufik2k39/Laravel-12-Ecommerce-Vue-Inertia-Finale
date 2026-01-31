<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Models\Product;
use App\Models\Cart;
use Inertia\Response;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    public function addcart(Product $product, CartRequest $request): RedirectResponse
    {
        $user_id = Auth::id();
        $product_id = $product->id;

        $existing_cart = Cart::where('product_id', $product_id)
            ->where('user_id', $user_id)
            ->first();

        if ($existing_cart === null) {
            Cart::create([
                'user_id'    => $user_id,
                'product_id' => $product_id,
                'amount'     => $request->amount,
            ]);
        } else {
            $change_cart->update([
                'amount' => $existing_cart->amount + $request->amount,
            ]);
        }

        flashMessage('Product added to cart successfully');
        return Redirect::route('carts.show');
    }
    public function show(): Response
    {
    $user_id = Auth::id();
    $carts = Cart::where('user_id', $user_id)
                 ->with('product')
                 ->get();

    return Inertia::render('Carts/Show', [
        'carts' => $carts,
        ]);
    }
    public function update(CartRequest $request, Cart $cart): RedirectResponse
    {
    $validated = $request->validated();
    $cart->update([
        'amount' => $validated['amount'],
    ]);
    flashMessage('Cart updated successfully');
    return redirect()->route('carts.show', $cart);
    }
    public function delete(Cart $cart): RedirectResponse
    {
        $cart->delete();

        flashMessage('Cart deleted successfully');
        return to_route('carts.show');
    }
}