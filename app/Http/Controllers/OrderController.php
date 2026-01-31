<?php
namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class OrderController extends Controller
{
    public function checkout(): RedirectResponse
    {
        $userId = Auth::id();
        $carts  = Cart::where('user_id', $userId)->get();
        if ($carts->isEmpty()) {
            flashMessage('Your cart is empty');
            return back();
        }
        $order = Order::create([
            'user_id' => $userId,
        ]);
        foreach ($carts as $cart) {
            $product = Product::find($cart->product_id);
            if ($product) {
                $product->update([
                    'stock' => $product->stock - $cart->amount,
                ]);
                Transaction::create([
                    'amount'     => $cart->amount,
                    'order_id'   => $order->id,
                    'product_id' => $cart->product_id,
                ]);
            }
            $cart->delete();
        }
        flashMessage('Checkout completed successfully');
        return redirect()->route('orders.show', $order->id);
    }
    public function transaction(): Response
    {
        $dataTransactions = Transaction::with('product', 'user')
        ->latest()
        ->limit(10)
        ->get();

        return Inertia::render('Orders/Transaction', [
            'dataTransactions' => $dataTransactions,
        ]);
    }
    public function index(): Response
    {
        return Inertia::render('Orders/Index', [
            'orders' => Order::all()->map(fn ($order) => [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'status' => $order->status,
                'created_at' => $order->created_at->toDateTimeString(),
                'updated_at' => $order->updated_at->toDateTimeString(),
                'show_url' => route('orders.show', $order),
            ]),
        ]);
    }
    public function show($id)
    {
    $order = Order::with('transactions.product', 'user')->findOrFail($id);
    return Inertia::render('Orders/Show', [
        'order' => $order,
        'items' => $order->items,
        'transaction' => $order->transaction,
        'pay_url' => route('orders.pay', $order),
        ]);
    }
    public function pay(Request $request, Order $order): RedirectResponse
    {
    $receiptPath = null;
    if ($request->hasFile('payment_receipt')) {
        $receiptPath = $request->file('payment_receipt')->store('orders/receipts', 'public');
    }
    $order->update([
        'payment_receipt' => $receiptPath,
    ]);
    flashMessage('Payment receipt uploaded successfully');
    return back();
    }
    public function confirm(Order $order): RedirectResponse
    {
    $order->update([
        'is_paid' => true,
    ]);
    flashMessage('Payment confirmed successfully');
    return redirect()->route('orders.show', $order);
    }
}