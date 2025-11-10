@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <h4 class="mb-3">Dashboard</h4>
      <p class="text-muted">Quick access to modules.</p>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">User Management</h5>
            <small class="text-muted">Manage users (read-only)</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.catalog.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">Products</h5>
            <small class="text-muted">Manage products & categories</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.contacts.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">Customers & Suppliers</h5>
            <small class="text-muted">Manage Customers & Suppliers</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.sales.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">Sales</h5>
            <small class="text-muted">Create sales, print, view transactions</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.purchases.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">Purchases</h5>
            <small class="text-muted">Record purchases, update stock, print invoice</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.cash.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">Cash & Transactions</h5>
            <small class="text-muted">Cash in/out and balance</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.stock.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">Stock Management</h5>
            <small class="text-muted">Opname & Adjustment</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <a href="{{ route('admin.reports.index') }}" class="text-decoration-none text-reset">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-1">Reports</h5>
            <small class="text-muted">Sales, Purchases, P&L, Logs</small>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>
@endsection
