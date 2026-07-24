<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:articles,id',
            'items.*.quantity' => 'required|integer|min:1|max:10',
            'items.*.size' => 'nullable|string|max:20',
            'items.*.color' => 'nullable|string|max:50',
            'currency' => 'nullable|string|in:FCFA,EUR,USD,GBP,XOF',
            'locale' => 'nullable|string|in:fr,en',
            'promo_code' => 'nullable|string|max:50',
            'billing_address' => 'nullable|array',
            'billing_address.line1' => 'nullable|string|max:255',
            'billing_address.city' => 'nullable|string|max:255',
            'billing_address.postal_code' => 'nullable|string|max:20',
            'billing_address.country' => 'nullable|string|max:100',
            'billing_address.phone' => 'nullable|string|max:20',
            'shipping_address' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Le panier est vide.',
            'items.min' => 'Le panier est vide.',
            'items.*.product_id.required' => 'Un produit est invalide.',
            'items.*.product_id.exists' => 'Un produit n\'existe plus dans notre catalogue.',
            'items.*.quantity.min' => 'La quantité minimale est de 1.',
            'items.*.quantity.max' => 'La quantité maximale par article est de 10.',
        ];
    }
}
