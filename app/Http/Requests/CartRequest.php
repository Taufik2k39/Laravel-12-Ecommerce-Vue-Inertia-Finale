<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
    
    $product = $this->route('products') ?? $this->route('carts')?->product;
    if (!$product) {
        return [
            'amount' => 'required|integer|min:1',
        ];
    }
    $existing_cart = $product->carts()
        ->where('user_id', auth()->id())
        ->first();
    $maxAmount = $existing_cart
        ? $product->stock - $existing_cart->amount
        : $product->stock;
    $change_cart = $product->carts()
        ->where('user_id', auth()->id())
        ->first();
    $maxAmount = $change_cart
        ? $product->stock - $change_cart->amount
        : $product->stock;    
    $maxAmount = max($maxAmount, 0);
    return [
        'amount' => 'required|integer|gte:1|lte:' . $maxAmount,
        ];
    }
}
