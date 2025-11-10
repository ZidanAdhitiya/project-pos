@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">All Cash Transactions</h6>
          <div class="w-100">
            <form method="GET" class="row g-2 align-items-end">
              <div class="col-12 col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
              </div>
              <div class="col-12 col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
              </div>
              <div class="col-12 col-md-3">
                <label class="form-label">Cash</label>
                <select name="cash_id" class="form-select form-select-sm">
                  <option value="">All</option>
                  @foreach($cashes as $c)
                    <option value="{{ $c->id }}" {{ (string)$cashId === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-md-3">
                <label class="form-label">Category</label>
                <select name="transaction_category_id" class="form-select form-select-sm">
                  <option value="">All</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string)$catId === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-md-2">
                <label class="form-label">Search</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Name">
              </div>
              <div class="col-12 d-flex gap-2 justify-content-end">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.cash.transactions') }}">Reset</a>
                <button class="btn btn-sm btn-primary">Apply</button>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.cash.transactions.print', request()->query()) }}" target="_blank">Printable Report</a>
                <a class="btn btn-sm btn-success" href="{{ route('admin.cash.transactions.pdf', request()->query()) }}" target="_blank">Export PDF</a>
              </div>
            </form>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Date</th>
                  <th>Cash</th>
                  <th>Category</th>
                  <th>Name</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                @forelse($transactions as $i => $t)
                  <tr>
                    <td>{{ $transactions->firstItem() + $i }}</td>
                    <td>{{ $t->date }}</td>
                    <td>{{ $t->cash?->name }}</td>
                    <td>{{ $t->category?->name }}</td>
                    <td>{{ $t->name }}</td>
                    <td class="{{ strtolower($t->category?->parent_type) === 'out' ? 'text-danger' : 'text-success' }}">{{ number_format($t->amount, 2) }}</td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="text-center text-muted">No transactions</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{ $transactions->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
