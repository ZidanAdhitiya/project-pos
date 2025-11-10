@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12 col-xl-8">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Order Detail</h6>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
            <a href="{{ route('admin.sales.print', $order) }}" target="_blank" class="btn btn-sm btn-outline-primary">Print</a>
          </div>
        </div>
        <div class="card-body">
          <div class="mb-2">
            <strong>Order No:</strong> {{ $order->order_number }}
          </div>
          <div class="mb-2">
            <strong>Date:</strong> {{ $order->order_date }}
          </div>
          <div class="mb-2">
            <strong>Customer:</strong> {{ $order->customer?->name ?? 'Walk-in' }}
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
                @foreach($order->orderItems as $i => $it)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $it->product?->name }}</td>
                    <td>{{ rtrim(rtrim(number_format($it->quantity, 4), '0'), '.') }}</td>
                    <td>{{ number_format($it->order_price, 2) }}</td>
                    <td>{{ number_format($it->total_price, 2) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="text-end">
            <div>Total Before: <strong>{{ number_format($order->total_cost_before, 2) }}</strong></div>
            <div>Discount (%): <strong>{{ number_format($order->percent_discount, 2) }}</strong></div>
            <div>Discount (Rp): <strong>{{ number_format($order->amount_discount, 2) }}</strong></div>
            <div>Total: <strong>{{ number_format($order->total_cost, 2) }}</strong></div>
            <div>Paid: <strong>{{ number_format($order->input_payment, 2) }}</strong></div>
            <div>Change: <strong>{{ number_format($order->return_payment, 2) }}</strong></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
