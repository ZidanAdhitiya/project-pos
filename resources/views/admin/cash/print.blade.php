<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cash Transactions Report</title>
  <style>
    body { font-family: Arial, sans-serif; }
    .container { max-width: 900px; margin: 0 auto; }
    .text-center { text-align: center; }
    .mb-1 { margin-bottom: .25rem; }
    .mb-2 { margin-bottom: .5rem; }
    .mb-3 { margin-bottom: 1rem; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 6px 4px; font-size: 12px; border-bottom: 1px solid #eee; }
    .text-right { text-align: right; }
    .text-success { color: #198754; }
    .text-danger { color: #dc3545; }
    .muted { color: #666; }
    .totals { margin-top: 12px; border-top: 1px solid #333; padding-top: 8px; }
  </style>
</head>
<body onload="window.print()">
  <div class="container">
    <h3 class="text-center mb-2">Cash Transactions Report</h3>

    <div class="mb-3 muted">
      <div>Filters:</div>
      <div>
        Date: {{ $dateFrom ?? '-' }} to {{ $dateTo ?? '-' }} |
        Cash: {{ $cashId ? ($transactions->first()->cash?->name ?? '-') : 'All' }} |
        Category: {{ $catId ? ($transactions->first()->category?->name ?? '-') : 'All' }} |
        Search: {{ $q ?: '-' }}
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th style="width: 120px;">Date</th>
          <th>Cash</th>
          <th>Category</th>
          <th>Name</th>
          <th class="text-right">Amount</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transactions as $t)
          <tr>
            <td>{{ $t->date }}</td>
            <td>{{ $t->cash?->name }}</td>
            <td>{{ $t->category?->name }}</td>
            <td>{{ $t->name }}</td>
            <td class="text-right {{ strtolower($t->category?->parent_type) === 'out' ? 'text-danger' : 'text-success' }}">{{ number_format($t->amount, 2) }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center muted">No transactions found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="totals">
      <div><strong>Total In:</strong> {{ number_format($totalIn, 2) }}</div>
      <div><strong>Total Out:</strong> {{ number_format($totalOut, 2) }}</div>
      <div><strong>Net:</strong> {{ number_format($totalIn - $totalOut, 2) }}</div>
    </div>
  </div>
</body>
</html>
