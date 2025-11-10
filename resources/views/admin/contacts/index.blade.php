@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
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
    <div class="col-12">
      <h4 class="mb-3">Customer & Supplier Management</h4>
    </div>

    <!-- Customers -->
    <div class="col-12 col-lg-6">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Customers</h6>
        </div>
        <div class="card-body">
          <form class="row g-2 mb-3" method="GET">
            <div class="col">
              <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search name/email/phone">
            </div>
            <div class="col-auto">
              <button class="btn btn-outline-secondary">Search</button>
            </div>
          </form>

          <form method="POST" action="{{ route('admin.contacts.customers.store') }}" class="mb-3">
            @csrf
            <div class="row g-2">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Customer name" required>
              </div>
              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Email">
              </div>
              <div class="col-md-6">
                <input type="text" name="phone" class="form-control" placeholder="Phone">
              </div>
              <div class="col-md-6">
                <input type="number" name="customer_category_id" class="form-control" placeholder="Category ID (optional)">
              </div>
              <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary">Add Customer</button>
              </div>
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th style="width:150px">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($customers as $i => $c)
                  <tr>
                    <td>{{ $customers->firstItem() + $i }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->phone }}</td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editCustomer{{ $c->id }}">Edit</button>
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCustomer{{ $c->id }}">Delete</button>
                      </div>

                      <!-- Edit Customer Modal -->
                      <div class="modal fade" id="editCustomer{{ $c->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Customer</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="{{ route('admin.contacts.customers.update', $c) }}">
                              @csrf
                              @method('PUT')
                              <div class="modal-body">
                                <div class="mb-2">
                                  <label class="form-label">Name</label>
                                  <input type="text" name="name" class="form-control" value="{{ $c->name }}" required>
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Email</label>
                                  <input type="email" name="email" class="form-control" value="{{ $c->email }}">
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Phone</label>
                                  <input type="text" name="phone" class="form-control" value="{{ $c->phone }}">
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Category ID</label>
                                  <input type="number" name="customer_category_id" class="form-control" value="{{ $c->customer_category_id }}">
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button class="btn btn-primary">Save</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>

                      <!-- Delete Customer Modal -->
                      <div class="modal fade" id="deleteCustomer{{ $c->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Delete Customer</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              Delete customer <strong>{{ $c->name }}</strong>?
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              <form method="POST" action="{{ route('admin.contacts.customers.destroy', $c) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">Delete</button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>

                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="text-center text-muted">No customers</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{ $customers->links() }}
        </div>
      </div>
    </div>

    <!-- Suppliers -->
    <div class="col-12 col-lg-6">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Suppliers</h6>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.contacts.suppliers.store') }}" class="mb-3">
            @csrf
            <div class="row g-2">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Supplier name" required>
              </div>
              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Email">
              </div>
              <div class="col-md-6">
                <input type="text" name="phone" class="form-control" placeholder="Phone">
              </div>
              <div class="col-12">
                <textarea name="address" class="form-control" rows="2" placeholder="Address (optional)"></textarea>
              </div>
              <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary">Add Supplier</button>
              </div>
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th style="width:150px">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($suppliers as $i => $s)
                  <tr>
                    <td>{{ $suppliers->firstItem() + $i }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->email }}</td>
                    <td>{{ $s->phone }}</td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editSupplier{{ $s->id }}">Edit</button>
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteSupplier{{ $s->id }}">Delete</button>
                      </div>

                      <!-- Edit Supplier Modal -->
                      <div class="modal fade" id="editSupplier{{ $s->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Supplier</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="{{ route('admin.contacts.suppliers.update', $s) }}">
                              @csrf
                              @method('PUT')
                              <div class="modal-body">
                                <div class="mb-2">
                                  <label class="form-label">Name</label>
                                  <input type="text" name="name" class="form-control" value="{{ $s->name }}" required>
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Email</label>
                                  <input type="email" name="email" class="form-control" value="{{ $s->email }}">
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Phone</label>
                                  <input type="text" name="phone" class="form-control" value="{{ $s->phone }}">
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Address</label>
                                  <textarea name="address" class="form-control" rows="2">{{ $s->address }}</textarea>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button class="btn btn-primary">Save</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>

                      <!-- Delete Supplier Modal -->
                      <div class="modal fade" id="deleteSupplier{{ $s->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Delete Supplier</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              Delete supplier <strong>{{ $s->name }}</strong>?
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              <form method="POST" action="{{ route('admin.contacts.suppliers.destroy', $s) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">Delete</button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>

                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="text-center text-muted">No suppliers</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{ $suppliers->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
