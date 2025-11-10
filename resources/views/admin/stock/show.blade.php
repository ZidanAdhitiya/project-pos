@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12 col-xl-8">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Stock Opname Detail</h6>
          <a href="{{ route('admin.stock.opnames') }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
        <div class="card-body">
          <div class="mb-2"><strong>No:</strong> {{ $opname->opname_number }}</div>
          <div class="mb-2"><strong>Date:</strong> {{ $opname->opname_date }}</div>
          <div class="mb-3"><strong>Description:</strong> {{ $opname->description ?? '-' }}</div>

          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Product</th>
                  <th>System</th>
                  <th>Physical</th>
                  <th>Difference</th>
                  <th>Detail</th>
                </tr>
              </thead>
              <tbody>
                @foreach($opname->details as $i => $d)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $productMap[$d->product_id] ?? $d->product_id }}</td>
                    <td>{{ rtrim(rtrim(number_format($d->system_stock, 4), '0'), '.') }}</td>
                    <td>{{ rtrim(rtrim(number_format($d->physical_stock, 4), '0'), '.') }}</td>
                    <td class="{{ $d->difference < 0 ? 'text-danger' : 'text-success' }}">{{ rtrim(rtrim(number_format($d->difference, 4), '0'), '.') }}</td>
                    <td>{{ $d->description_detail ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
