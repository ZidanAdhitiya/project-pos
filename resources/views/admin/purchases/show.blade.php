@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12 col-xl-8">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Purchase Detail</h6>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.purchases.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
            <a href="{{ route('admin.purchases.print', $purchase) }}" target="_blank" class="btn btn-sm btn-outline-primary">Print</a>
          </div>
        </div>
        <div class="card-body">
          <div class="mb-2">
            <strong>PO No:</strong> {{ $purchase->purchase_number }}
          </div>
          <div class="mb-2">
            <strong>Date:</strong> {{ $purchase->purchase_date }}
          </div>
          <div class="mb-2">
            <strong>Supplier:</strong> {{ $purchase->supplier?->name ?? '-' }}
          </div>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Price</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody>
                @foreach($purchase->purchaseItems as $i => $it)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $it->product?->name }}</td>
                    <td>{{ rtrim(rtrim(number_format($it->quantity, 4), '0'), '.') }}</td>
                    <td>{{ number_format($it->purchase_price, 2) }}</td>
                    <td>{{ number_format($it->total_price, 2) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="text-end">
            <div>Total: <strong>{{ number_format($purchase->total_cost, 2) }}</strong></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
