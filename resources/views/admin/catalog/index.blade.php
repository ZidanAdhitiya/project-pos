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
    <div class="col-12">
      <h4 class="mb-3">Catalog Management</h4>
    </div>

    <!-- Categories Column -->
    <div class="col-12 col-lg-5">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Categories</h6>
        </div>
        <div class="card-body">
          <form class="row g-2 mb-3" method="GET">
            <div class="col">
              <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search categories/products">
            </div>
            <div class="col-auto">
              <button class="btn btn-outline-secondary">Search</button>
            </div>
          </form>

          <form method="POST" action="{{ route('admin.catalog.categories.store') }}" class="mb-3">
            @csrf
            <div class="row g-2">
              <div class="col-6">
                <input type="text" name="name" class="form-control" placeholder="New category name" required>
              </div>
              <div class="col-3">
                <input type="number" name="position" class="form-control" placeholder="Position">
              </div>
              <div class="col-12">
                <input type="text" name="image" class="form-control" placeholder="Image URL (optional)">
              </div>
              <div class="col-12">
                <textarea name="description" class="form-control" rows="2" placeholder="Description (optional)"></textarea>
              </div>
              <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary">Add Category</button>
              </div>
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Position</th>
                  <th style="width:150px">Actions</th>
                </tr>
              </thead>
              <tbody>
              @forelse($categories as $i => $cat)
                <tr>
                  <td>{{ $categories->firstItem() + $i }}</td>
                  <td>{{ $cat->name }}</td>
                  <td>{{ $cat->position }}</td>
                  <td>
                    <div class="btn-group btn-group-sm">
                      <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editCategory{{ $cat->id }}">Edit</button>
                      <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCategory{{ $cat->id }}">Delete</button>
                    </div>

                    <!-- Edit Category Modal -->
                    <div class="modal fade" id="editCategory{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Edit Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <form method="POST" action="{{ route('admin.catalog.categories.update', $cat) }}">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                              <div class="mb-2">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                              </div>
                              <div class="mb-2">
                                <label class="form-label">Position</label>
                                <input type="number" name="position" class="form-control" value="{{ $cat->position }}">
                              </div>
                              <div class="mb-2">
                                <label class="form-label">Image URL</label>
                                <input type="text" name="image" class="form-control" value="{{ $cat->image }}">
                              </div>
                              <div class="mb-2">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ $cat->description }}</textarea>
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

                    <!-- Delete Category Modal -->
                    <div class="modal fade" id="deleteCategory{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Delete Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            Delete category <strong>{{ $cat->name }}</strong>?
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <form method="POST" action="{{ route('admin.catalog.categories.destroy', $cat) }}">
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
                <tr><td colspan="4" class="text-center text-muted">No categories</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
          {{ $categories->links() }}
        </div>
      </div>
    </div>

    <!-- Products Column -->
    <div class="col-12 col-lg-7">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Products</h6>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.catalog.products.store') }}" class="mb-3">
            @csrf
            <div class="row g-2">
              <div class="col-md-5">
                <input type="text" name="name" class="form-control" placeholder="New product name" required>
              </div>
              <div class="col-md-4">
                <select name="category_id" class="form-select" required>
                  <option value="" disabled selected>Choose category</option>
                  @foreach(\App\Models\Category::orderBy('name')->get() as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 d-grid">
                <button class="btn btn-primary">Add Product</button>
              </div>
              <div class="col-12">
                <textarea name="description" class="form-control" rows="2" placeholder="Description (optional)"></textarea>
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input type="hidden" name="status_active" value="0">
                  <input class="form-check-input" type="checkbox" name="status_active" id="p_active_new" value="1" checked>
                  <label class="form-check-label" for="p_active_new">Active</label>
                </div>
              </div>
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Category</th>
                  <th>Status</th>
                  <th style="width:180px">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($products as $i => $p)
                  <tr>
                    <td>{{ $products->firstItem() + $i }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->category?->name }}</td>
                    <td><span class="badge bg-{{ $p->status_active ? 'success' : 'secondary' }}">{{ $p->status_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editProduct{{ $p->id }}">Edit</button>
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteProduct{{ $p->id }}">Delete</button>
                      </div>

                      <!-- Edit Product Modal -->
                      <div class="modal fade" id="editProduct{{ $p->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Product</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="{{ route('admin.catalog.products.update', $p) }}">
                              @csrf
                              @method('PUT')
                              <div class="modal-body">
                                <div class="mb-2">
                                  <label class="form-label">Name</label>
                                  <input type="text" name="name" class="form-control" value="{{ $p->name }}" required>
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Category</label>
                                  <select name="category_id" class="form-select" required>
                                    @foreach(\App\Models\Category::orderBy('name')->get() as $c)
                                      <option value="{{ $c->id }}" {{ $p->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                    @endforeach
                                  </select>
                                </div>
                                <div class="mb-2">
                                  <label class="form-label">Description</label>
                                  <textarea name="description" class="form-control" rows="3">{{ $p->description }}</textarea>
                                </div>
                                <div class="form-check">
                                  <input type="hidden" name="status_active" value="0">
                                  <input class="form-check-input" type="checkbox" name="status_active" id="p_active_{{ $p->id }}" value="1" {{ $p->status_active ? 'checked' : '' }}>
                                  <label class="form-check-label" for="p_active_{{ $p->id }}">Active</label>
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

                      <!-- Delete Product Modal -->
                      <div class="modal fade" id="deleteProduct{{ $p->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Delete Product</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              Delete product <strong>{{ $p->name }}</strong>?
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              <form method="POST" action="{{ route('admin.catalog.products.destroy', $p) }}">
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
                  <tr><td colspan="5" class="text-center text-muted">No products</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{ $products->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
