<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartItemController extends Controller
{
    public function index()
    {
        return CartItemResource::collection(
            CartItem::with(['product', 'user'])->latest()->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_profile_id' => 'required|exists:user_profiles,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::create($validated);

        return new CartItemResource(
            $cartItem->load(['product', 'user'])
        );
    }

    public function show(CartItem $cartItem)
    {
        return new CartItemResource(
            $cartItem->load(['product', 'user'])
        );
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'user_profile_id' => 'sometimes|required|exists:user_profiles,id',
            'product_id' => 'sometimes|required|exists:products,id',
            'quantity' => 'sometimes|required|integer|min:1',
        ]);

        $cartItem->update($validated);

        return new CartItemResource(
            $cartItem->load(['product', 'user'])
        );
    }

    public function destroy(CartItem $cartItem)
    {
        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart item deleted successfully'
        ]);
    }
}