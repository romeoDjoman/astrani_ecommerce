<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['items.article.pictures'])
            ->where('user_id', $request->user()->id)
            ->orderBy('order_date', 'desc')
            ->get();
            
        $ordersArray = $orders->toArray();
        $locale = app()->getLocale();

        foreach ($ordersArray as &$orderData) {
            foreach ($orderData['items'] as &$itemData) {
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
        }

        return response()->json($ordersArray);
    }

    public function show(Request $request, $id)
    {
        $order = Order::with(['items.article.pictures', 'statusHistories' => function($q) {
            $q->orderBy('created_at', 'asc');
        }])
        ->where('user_id', $request->user()->id)
        ->findOrFail($id);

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

        return response()->json($orderArray);
    }

    public function invoice(Request $request, $id)
    {
        $order = Order::with(['items', 'statusHistories'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.order', compact('order'));
        return $pdf->download('facture-'.$order->id.'.pdf');
    }
}
