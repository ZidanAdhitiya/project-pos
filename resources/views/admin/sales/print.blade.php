<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Receipt {{ $order->order_number }}</title>
  <style>
    body { font-family: Arial, sans-serif; }
    .receipt { max-width: 360px; margin: 0 auto; }
    .text-center { text-align: center; }
    .mb-1 { margin-bottom: .25rem; }
    .mb-2 { margin-bottom: .5rem; }
    .mb-3 { margin-bottom: 1rem; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 4px 0; font-size: 12px; }
    .total { border-top: 1px dashed #333; margin-top: 8px; padding-top: 8px; }
  </style>
</head>
<body onload="window.print()">
  <div class="receipt">
    <div class="text-center mb-2">
      <strong>Sales Receipt</strong>
    </div>
    <div class="mb-1">No: {{ $order->order_number }}</div>
    <div class="mb-1">Date: {{ $order->order_date }}</div>
    <div class="mb-3">Customer: {{ $order->customer?->name ?? 'Walk-in' }}</div>

    <table>
      <thead>
        <tr>
          <th class="text-left">Item</th>
          <th class="text-center">Qty</th>
          <th class="text-right">Price</th>
          <th class="text-right">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->orderItems as $it)
          <tr>
            <td>{{ $it->product?->name }}</td>
            <td class="text-center">{{ rtrim(rtrim(number_format($it->quantity, 4), '0'), '.') }}</td>
            <td class="text-right">{{ number_format($it->order_price, 2) }}</td>
            <td class="text-right">{{ number_format($it->total_price, 2) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="total">
      <div>Total Before: {{ number_format($order->total_cost_before, 2) }}</div>
      <div>Discount: {{ number_format($order->amount_discount + ($order->total_cost_before * ($order->percent_discount/100)), 2) }}</div>
      <div>Total: {{ number_format($order->total_cost, 2) }}</div>
      <div>Paid: {{ number_format($order->input_payment, 2) }}</div>
      <div>Change: {{ number_format($order->return_payment, 2) }}</div>
    </div>

    <div class="text-center mb-1">Thank you!</div>
  </div>
</body>
</html>
