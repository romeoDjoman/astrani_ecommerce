<!DOCTYPE html>
<html lang="{{ $order->locale ?? 'fr' }}">
<head>
    <meta charset="UTF-8">
    <title>Facture #{{ $order->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 40px; }
        .logo { font-size: 32px; font-weight: bold; font-family: serif; letter-spacing: 2px; }
        .details-container { width: 100%; margin-bottom: 30px; }
        .details-container td { vertical-align: top; }
        .title { font-size: 24px; font-weight: bold; margin-bottom: 20px; text-transform: uppercase; }
        .section-title { font-size: 16px; font-weight: bold; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px;}
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        table.items th, table.items td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        table.items th { background-color: #f9f9f9; text-transform: uppercase; font-size: 12px; }
        .totals { width: 50%; float: right; border-collapse: collapse; }
        .totals td { padding: 10px; text-align: right; }
        .totals .total-row { font-weight: bold; font-size: 18px; border-top: 2px solid #333; }
        .footer { clear: both; text-align: center; margin-top: 50px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>

    @php
        $lang = $order->locale ?? 'fr';
        $t = [
            'fr' => [
                'invoice' => 'FACTURE',
                'inv_no' => 'Facture N°:',
                'date' => 'Date:',
                'status' => 'Statut:',
                'billed_to' => 'Facturé à :',
                'shipping_addr' => 'Adresse de livraison :',
                'item' => 'Article',
                'details' => 'Détails',
                'qty' => 'Qté',
                'unit_price' => 'Prix Unitaire',
                'total' => 'Total',
                'product' => 'Produit',
                'size' => 'Taille:',
                'color' => 'Couleur:',
                'subtotal' => 'Sous-total :',
                'shipping_cost' => 'Frais de livraison :',
                'total_ttc' => 'Total TTC :',
                'thanks' => 'Merci pour votre achat chez Astrani !',
            ],
            'en' => [
                'invoice' => 'INVOICE',
                'inv_no' => 'Invoice No:',
                'date' => 'Date:',
                'status' => 'Status:',
                'billed_to' => 'Billed to:',
                'shipping_addr' => 'Shipping Address:',
                'item' => 'Item',
                'details' => 'Details',
                'qty' => 'Qty',
                'unit_price' => 'Unit Price',
                'total' => 'Total',
                'product' => 'Product',
                'size' => 'Size:',
                'color' => 'Color:',
                'subtotal' => 'Subtotal:',
                'shipping_cost' => 'Shipping Cost:',
                'total_ttc' => 'Total:',
                'thanks' => 'Thank you for your purchase at Astrani!',
            ]
        ];
        $trans = $t[$lang] ?? $t['fr'];

        $currencyCode = $order->currency ?? 'FCFA';
        $isEuro = ($currencyCode === 'EUR');
        
        function formatMoney($amount, $isEuro) {
            if ($isEuro) {
                $converted = round($amount / 655.957, 2);
                return number_format($converted, 2, ',', ' ') . ' €';
            }
            return number_format($amount, 0, ',', ' ') . ' FCFA';
        }
    @endphp

    <div class="header">
        <div class="logo">ASTRANI</div>
        <p>Maison de Maroquinerie</p>
    </div>

    <table class="details-container">
        <tr>
            <td style="width: 50%;">
                <div class="title">{{ $trans['invoice'] }}</div>
                <p><strong>{{ $trans['inv_no'] }}</strong> INV-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                <p><strong>{{ $trans['date'] }}</strong> {{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</p>
                <p><strong>{{ $trans['status'] }}</strong> {{ strtoupper($order->order_status) }}</p>
            </td>
            <td style="width: 50%; text-align: right;">
                <div class="section-title">{{ $trans['billed_to'] }}</div>
                <p><strong>{{ $order->billing_prenom }} {{ $order->billing_name }}</strong></p>
                <p>{{ $order->billing_email }}</p>
                <p>{{ $order->billing_phone }}</p>
                <br>
                <div class="section-title" style="border-bottom: 0;">{{ $trans['shipping_addr'] }}</div>
                <p>
                    @php
                        try {
                            $addr = json_decode($order->shipping_address, true);
                            echo ($addr['line1'] ?? '') . "<br>";
                            if(!empty($addr['line2'])) echo $addr['line2'] . "<br>";
                            echo ($addr['postal_code'] ?? '') . " " . ($addr['city'] ?? '') . "<br>";
                            echo $addr['country'] ?? '';
                        } catch (\Exception $e) {
                            echo nl2br(e($order->shipping_address));
                        }
                    @endphp
                </p>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>{{ $trans['item'] }}</th>
                <th>{{ $trans['details'] }}</th>
                <th style="text-align: center;">{{ $trans['qty'] }}</th>
                <th style="text-align: right;">{{ $trans['unit_price'] }}</th>
                <th style="text-align: right;">{{ $trans['total'] }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td><strong>{{ $trans['product'] }} #{{ $item->product_id }}</strong></td>
                <td>
                    {{ $trans['size'] }} {{ $item->item_size ?? 'N/A' }}<br>
                    {{ $trans['color'] }} {{ $item->item_color ?? 'N/A' }}
                </td>
                <td style="text-align: center;">{{ $item->quantity }}</td>
                <td style="text-align: right;">{{ formatMoney($item->item_price, $isEuro) }}</td>
                <td style="text-align: right;">{{ formatMoney($item->item_price * $item->quantity, $isEuro) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>{{ $trans['subtotal'] }}</td>
            <td>{{ formatMoney($order->order_subtotal, $isEuro) }}</td>
        </tr>
        <tr>
            <td>{{ $trans['shipping_cost'] }}</td>
            <td>{{ formatMoney($order->shipping_cost, $isEuro) }}</td>
        </tr>
        <tr class="total-row">
            <td>{{ $trans['total_ttc'] }}</td>
            <td>{{ formatMoney($order->order_total, $isEuro) }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>{{ $trans['thanks'] }}</p>
        <p>Astrani E-commerce - Contact: contact@astrani.com</p>
    </div>

</body>
</html>
