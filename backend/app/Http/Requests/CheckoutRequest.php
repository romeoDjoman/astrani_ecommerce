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
            'customer' => 'required|array',
            'customer.firstname' => 'required|string|max:255',
            'customer.lastname' => 'required|string|max:255',
            'customer.email' => 'required|email|max:255',
            'currency' => 'nullable|string|in:FCFA,EUR,USD,GBP,XOF',
            'locale' => 'nullable|string|in:fr,en',
            'promo_code' => 'nullable|string|max:50',
            'payment_provider' => 'nullable|string|in:cinetpay,jeko',
            'jeko_payment_method' => 'nullable|string|in:wave,orange,mtn,moov,djamo,jeko',
            'billing_address' => 'required|array',
            'billing_address.line1' => 'required|string|max:255',
            'billing_address.city' => 'required|string|max:255',
            'billing_address.postal_code' => 'nullable|string|max:20',
            'billing_address.country' => 'required|string|max:100',
            'billing_address.phone' => 'required|string|max:30',
            'shipping_address' => 'required|array',
            'shipping_address.line1' => 'required|string|max:255',
            'shipping_address.city' => 'required|string|max:255',
            'shipping_address.country' => 'required|string|max:100',
            'shipping_address.postal_code' => 'nullable|string|max:20',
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
            'customer.firstname.required' => 'Le prénom est obligatoire.',
            'customer.lastname.required' => 'Le nom est obligatoire.',
            'customer.email.required' => 'L’adresse e-mail est obligatoire.',
            'shipping_address.line1.required' => 'L’adresse de livraison est obligatoire.',
            'billing_address.line1.required' => 'L’adresse de facturation est obligatoire.',
        ];
    }
}
