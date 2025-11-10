@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3 mb-3">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header">
          <h6 class="mb-0">Reports (Sales, Purchases, Profit & Loss, Log Histories)</h6>
        </div>
        <div class="card-body">
          <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
              <label class="form-label">Date From</label>
              <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control">
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label">Date To</label>
              <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control">
            </div>
            <div class="col-12 col-md-6 d-flex gap-2 justify-content-end">
              <a class="btn btn-outline-secondary" href="{{ route('admin.reports.index') }}">Reset</a>
              <button class="btn btn-primary">Apply</button>
              <a class="btn btn-success" href="{{ route('admin.reports.pdf', request()->query()) }}" target="_blank">Export PDF</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-12 col-xl-6">
      <div class="card shadow-sm">
        <div class="card-header"><h6 class="mb-0">Sales (Total per Day)</h6></div>
        <div class="card-body">
          <canvas id="salesChart" height="140"></canvas>
          <div class="mt-2 text-end"><strong>Total Sales:</strong> {{ number_format($salesTotal, 2) }}</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-xl-6">
      <div class="card shadow-sm">
        <div class="card-header"><h6 class="mb-0">Purchases (Total per Day)</h6></div>
        <div class="card-body">
          <canvas id="purchasesChart" height="140"></canvas>
          <div class="mt-2 text-end"><strong>Total Purchases:</strong> {{ number_format($purchaseTotal, 2) }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 mt-1">
    <div class="col-12 col-xl-6">
      <div class="card shadow-sm h-100">
        <div class="card-header"><h6 class="mb-0">Profit & Loss (Simplified)</h6></div>
        <div class="card-body">
          <div class="row text-center">
            <div class="col-4">
              <div class="text-muted">Sales</div>
              <div class="display-6">{{ number_format($salesTotal, 2) }}</div>
            </div>
            <div class="col-4">
              <div class="text-muted">Purchases</div>
              <div class="display-6">{{ number_format($purchaseTotal, 2) }}</div>
            </div>
            <div class="col-4">
              <div class="text-muted">Profit</div>
              <div class="display-6 {{ $profit < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($profit, 2) }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-6">
      <div class="card shadow-sm h-100">
        <div class="card-header"><h6 class="mb-0">Log Histories (Recent Cash Transactions)</h6></div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Cash</th>
                  <th>Category</th>
                  <th>Name</th>
                  <th class="text-end">Amount</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentTransactions as $t)
                  <tr>
                    <td>{{ $t->date }}</td>
                    <td>{{ $t->cash?->name }}</td>
                    <td>{{ $t->category?->name }}</td>
                    <td>{{ $t->name }}</td>
                    <td class="text-end {{ strtolower($t->category?->parent_type) === 'out' ? 'text-danger' : 'text-success' }}">{{ number_format($t->amount, 2) }}</td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="text-center text-muted">No logs</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
  const salesData = {
    labels: @json($sales->pluck('d')),
    datasets: [{
      label: 'Sales',
      data: @json($sales->pluck('total')),
      borderColor: '#2563eb',
      backgroundColor: 'rgba(37,99,235,.15)',
      tension: .3,
      fill: true
    }]
  };
  const purchasesData = {
    labels: @json($purchases->pluck('d')),
    datasets: [{
      label: 'Purchases',
      data: @json($purchases->pluck('total')),
      borderColor: '#16a34a',
      backgroundColor: 'rgba(22,163,74,.15)',
      tension: .3,
      fill: true
    }]
  };
  const opts = {responsive:true, scales:{y:{beginAtZero:true}}};
  new Chart(document.getElementById('salesChart'), {type:'line', data:salesData, options:opts});
  new Chart(document.getElementById('purchasesChart'), {type:'line', data:purchasesData, options:opts});
})();
</script>
@endsection
