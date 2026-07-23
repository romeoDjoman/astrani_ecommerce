<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PromoCode;
use Illuminate\Support\Carbon;

class PromoCodeController extends Controller
{
    public function validateCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $code = strtoupper(trim($request->code));
        $subtotal = $request->subtotal;

        $promo = PromoCode::where('code', $code)->first();

        if (!$promo) {
            return response()->json(['error' => 'Code promo invalide.'], 404);
        }

        if (!$promo->is_active) {
            return response()->json(['error' => 'Ce code promo est inactif.'], 400);
        }

        if ($promo->expiry_date && Carbon::parse($promo->expiry_date)->isPast()) {
            return response()->json(['error' => 'Ce code promo est expiré.'], 400);
        }

        if ($promo->min_cart_value && $subtotal < $promo->min_cart_value) {
            return response()->json(['error' => 'Le montant de votre panier est insuffisant pour utiliser ce code.'], 400);
        }

        // Calculate discount
        $discountAmount = 0;
        if ($promo->type === 'percentage') {
            $discountAmount = ($subtotal * $promo->value) / 100;
        } elseif ($promo->type === 'fixed') {
            $discountAmount = $promo->value;
        }

        // Discount cannot be more than subtotal
        if ($discountAmount > $subtotal) {
            $discountAmount = $subtotal;
        }

        $newTotal = $subtotal - $discountAmount;

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'discount_amount' => round($discountAmount, 2),
            'new_total' => round($newTotal, 2),
            'type' => $promo->type,
            'value' => $promo->value,
            'description' => $promo->description,
        ]);
    }
}
