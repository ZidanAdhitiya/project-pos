<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cash Transactions Report (PDF)</title>
  <style>
    @page { margin: 24px; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
    .text-center { text-align: center; }
    .mb-1 { margin-bottom: 6px; }
    .mb-2 { margin-bottom: 10px; }
    .mb-3 { margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border-bottom: 1px solid #e5e7eb; padding: 6px 4px; }
    th { background: #f8fafc; text-align: left; }
    .right { text-align: right; }
    .muted { color: #6b7280; }
  </style>
</head>
<body>
  <h2 class="text-center mb-2">Cash Transactions Report</h2>
  <div class="mb-3 muted">
    <div>
      Date: {{ $dateFrom ?? '-' }} to {{ $dateTo ?? '-' }}
      | Cash: {{ $cashId ? ($transactions->first()->cash?->name ?? '-') : 'All' }}
      | Category: {{ $catId ? ($transactions->first()->category?->name ?? '-') : 'All' }}
      | Search: {{ $q ?: '-' }}
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width: 110px;">Date</th>
        <th>Cash</th>
        <th>Category</th>
        <th>Name</th>
        <th class="right" style="width: 120px;">Amount</th>
      </tr>
    </thead>
    <tbody>
      @forelse($transactions as $t)
        <tr>
          <td>{{ $t->date }}</td>
          <td>{{ $t->cash?->name }}</td>
          <td>{{ $t->category?->name }}</td>
          <td>{{ $t->name }}</td>
          <td class="right">{{ strtolower($t->category?->parent_type) === 'out' ? '-' : '' }}{{ number_format($t->amount, 2) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center muted">No transactions found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="mb-1"></div>
  <table>
    <tbody>
      <tr>
        <td><strong>Total In</strong></td>
        <td class="right">{{ number_format($totalIn, 2) }}</td>
      </tr>
      <tr>
        <td><strong>Total Out</strong></td>
        <td class="right">{{ number_format($totalOut, 2) }}</td>
      </tr>
      <tr>
        <td><strong>Net</strong></td>
        <td class="right">{{ number_format($totalIn - $totalOut, 2) }}</td>
      </tr>
    </tbody>
  </table>
</body>
</html>
