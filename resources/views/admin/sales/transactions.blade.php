@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Sales Transactions</h6>
          <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search order no / customer">
            <button class="btn btn-sm btn-outline-secondary">Search</button>
          </form>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Order No</th>
                  <th>Date</th>
                  <th>Customer</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th style="width:180px"></th>
                </tr>
              </thead>
              <tbody>
                @forelse($orders as $i => $o)
                  <tr>
                    <td>{{ $orders->firstItem() + $i }}</td>
                    <td>{{ $o->order_number }}</td>
                    <td>{{ $o->order_date }}</td>
                    <td>{{ $o->customer?->name ?? 'Walk-in' }}</td>
                    <td>{{ number_format($o->total_cost, 2) }}</td>
                    <td><span class="badge bg-{{ $o->status === 'paid' ? 'success' : 'secondary' }}">{{ ucfirst($o->status) }}</span></td>
                    <td>
                      <a href="{{ route('admin.sales.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a>
                      <a href="{{ route('admin.sales.print', $o) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Print</a>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="7" class="text-center text-muted">No transactions</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{ $orders->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
