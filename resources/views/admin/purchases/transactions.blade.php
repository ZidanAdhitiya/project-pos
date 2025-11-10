@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Purchase Transactions</h6>
          <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search PO no / supplier">
            <button class="btn btn-sm btn-outline-secondary">Search</button>
          </form>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>PO No</th>
                  <th>Date</th>
                  <th>Supplier</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th style="width:180px"></th>
                </tr>
              </thead>
              <tbody>
                @forelse($purchases as $i => $o)
                  <tr>
                    <td>{{ $purchases->firstItem() + $i }}</td>
                    <td>{{ $o->purchase_number }}</td>
                    <td>{{ $o->purchase_date }}</td>
                    <td>{{ $o->supplier?->name ?? '-' }}</td>
                    <td>{{ number_format($o->total_cost, 2) }}</td>
                    <td><span class="badge bg-{{ $o->status === 'received' ? 'success' : 'secondary' }}">{{ ucfirst($o->status) }}</span></td>
                    <td>
                      <a href="{{ route('admin.purchases.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a>
                      <a href="{{ route('admin.purchases.print', $o) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Print</a>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="7" class="text-center text-muted">No transactions</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{ $purchases->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
