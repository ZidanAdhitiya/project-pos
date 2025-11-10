<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reports (Sales, Purchases, Profit & Loss)</title>
  <style>
    @page { margin: 24px; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
    h2, h3 { margin: 0 0 8px 0; }
    .mb-1 { margin-bottom: 6px; }
    .mb-2 { margin-bottom: 10px; }
    .mb-3 { margin-bottom: 16px; }
    .muted { color: #6b7280; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border-bottom: 1px solid #e5e7eb; padding: 6px 4px; text-align: left; }
    th { background: #f8fafc; }
    .right { text-align: right; }
  </style>
</head>
<body>
  <h2>Reports</h2>
  <div class="mb-2 muted">Period: {{ $dateFrom }} to {{ $dateTo }}</div>

  <h3 class="mb-1">Sales (Total per Day)</h3>
  <table class="mb-3">
    <thead>
      <tr>
        <th style="width: 140px;">Date</th>
        <th class="right">Total</th>
      </tr>
    </thead>
    <tbody>
      @forelse($sales as $row)
        <tr>
          <td>{{ $row->d }}</td>
          <td class="right">{{ number_format($row->total, 2) }}</td>
        </tr>
      @empty
        <tr><td colspan="2" class="muted">No data</td></tr>
      @endforelse
      <tr>
        <td><strong>Grand Total</strong></td>
        <td class="right"><strong>{{ number_format($salesTotal, 2) }}</strong></td>
      </tr>
    </tbody>
  </table>

  <h3 class="mb-1">Purchases (Total per Day)</h3>
  <table class="mb-3">
    <thead>
      <tr>
        <th style="width: 140px;">Date</th>
        <th class="right">Total</th>
      </tr>
    </thead>
    <tbody>
      @forelse($purchases as $row)
        <tr>
          <td>{{ $row->d }}</td>
          <td class="right">{{ number_format($row->total, 2) }}</td>
        </tr>
      @empty
        <tr><td colspan="2" class="muted">No data</td></tr>
      @endforelse
      <tr>
        <td><strong>Grand Total</strong></td>
        <td class="right"><strong>{{ number_format($purchaseTotal, 2) }}</strong></td>
      </tr>
    </tbody>
  </table>

  <h3 class="mb-1">Profit & Loss (Simplified)</h3>
  <table>
    <tbody>
      <tr>
        <td>Sales</td>
        <td class="right">{{ number_format($salesTotal, 2) }}</td>
      </tr>
      <tr>
        <td>Purchases</td>
        <td class="right">{{ number_format($purchaseTotal, 2) }}</td>
      </tr>
      <tr>
        <td><strong>Profit</strong></td>
        <td class="right"><strong>{{ number_format($salesTotal - $purchaseTotal, 2) }}</strong></td>
      </tr>
    </tbody>
  </table>
</body>
</html>
