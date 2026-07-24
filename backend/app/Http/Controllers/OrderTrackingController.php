<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderTrackingController extends Controller
{
    public function track(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'email' => 'required|email'
        ]);

        $order = Order::with('statusHistories', 'items.product')
            ->where(function($query) use ($request) {
                $query->where('tracking_number', $request->order_id)
                      ->orWhere('id', $request->order_id);
            })
            ->where('billing_email', $request->email)
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'Commande introuvable. Veuillez vérifier votre numéro de commande et votre adresse e-mail.'
            ], 404);
        }

        $orderArray = $order->toArray();
        $locale = app()->getLocale();

        foreach ($orderArray['items'] as &$itemData) {
            if (isset($itemData['article'])) {
                $nom = $itemData['article']['nom'] ?? '';
                if (is_array($nom)) {
                    $itemData['article']['nom'] = $nom[$locale] ?? $nom['fr'] ?? '';
                }
                $desc = $itemData['article']['description'] ?? '';
                if (is_array($desc)) {
                    $itemData['article']['description'] = $desc[$locale] ?? $desc['fr'] ?? '';
                }
            }
        }

        return response()->json([
            'order' => $orderArray
        ]);
    }
    public function downloadInvoice(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'email' => 'required|email'
        ]);

        $order = Order::with(['items', 'statusHistories'])
            ->where(function($query) use ($request) {
                $query->where('tracking_number', $request->order_id)
                      ->orWhere('id', $request->order_id);
            })
            ->where('billing_email', $request->email)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Commande introuvable'], 404);
        }

        $invoicePath = "invoices/order_{$order->id}.pdf";
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($invoicePath)) {
            return response()->download(\Illuminate\Support\Facades\Storage::disk('public')->path($invoicePath), 'facture-'.($order->tracking_number ?? $order->id).'.pdf');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.order', compact('order'));
        return $pdf->download('facture-'.($order->tracking_number ?? $order->id).'.pdf');
    }

    public function emailInvoice(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'email' => 'required|email'
        ]);

        $order = Order::with(['items', 'statusHistories'])
            ->where(function($query) use ($request) {
                $query->where('tracking_number', $request->order_id)
                      ->orWhere('id', $request->order_id);
            })
            ->where('billing_email', $request->email)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Commande introuvable'], 404);
        }

        \Illuminate\Support\Facades\Mail::to($order->billing_email)
            ->send(new \App\Mail\OrderInvoiceMail($order));

        return response()->json(['message' => 'Facture envoyée avec succès par email.']);
    }
}
