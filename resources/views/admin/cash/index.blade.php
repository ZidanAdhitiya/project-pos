@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row g-3">
    <div class="col-12 col-xl-5">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Balance</h6>
        </div>
        <div class="card-body">
          <div class="display-6">Rp {{ number_format($balance, 2) }}</div>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Quick Transaction</h6>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.cash.transactions.store') }}" class="row g-2">
            @csrf
            <div class="col-12 col-md-4">
              <label class="form-label">Date</label>
              <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label">Cash</label>
              <select name="cash_id" class="form-select" required>
                @foreach($cashes as $c)
                  <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label">Category</label>
              <select name="transaction_category_id" class="form-select" required>
                <option value="" selected disabled>Pilih kategori (Kas Masuk/Keluar)</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" placeholder="e.g. Sales, Top-up Capital, Purchase, Salary" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Amount</label>
              <input type="number" step="0.01" min="0" name="amount" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="2" placeholder="Optional"></textarea>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-7">
      <div class="card shadow-sm h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Recent Transactions</h6>
          <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.cash.transactions') }}">All Transactions</a>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.cash.transactions.print') }}" target="_blank">Printable Report</a>
            <a class="btn btn-sm btn-primary" href="{{ route('admin.cash.transactions.pdf') }}" target="_blank">Export PDF</a>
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
                  <th>Name</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                @forelse($transactions as $i => $t)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->date }}</td>
                    <td>{{ $t->cash?->name }}</td>
                    <td>{{ $t->name }}</td>
                    <td class="{{ strtolower($t->category?->parent_type) === 'out' ? 'text-danger' : 'text-success' }}">{{ number_format($t->amount, 2) }}</td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="text-center text-muted">No transactions</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
