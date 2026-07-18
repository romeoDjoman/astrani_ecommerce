<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->orderBy('order_date', 'desc')
            ->get();
            
        return response()->json($orders);
    }

    public function show(Request $request, $id)
    {
        $order = Order::with(['items', 'statusHistories' => function($q) {
            $q->orderBy('created_at', 'asc');
        }])
        ->where('user_id', $request->user()->id)
        ->findOrFail($id);

        return response()->json($order);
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
