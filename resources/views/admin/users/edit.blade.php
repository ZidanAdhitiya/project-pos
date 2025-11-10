@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-lg-8">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Edit User</h5>
          <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
        <div class="card-body">
          @if (session('status'))
            <div class="alert alert-info">{{ session('status') }}</div>
          @endif

          <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" />
            </div>

            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" readonly disabled />
              <div class="form-text">Username is locked and cannot be changed.</div>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" readonly disabled />
              <div class="form-text">Email is locked and cannot be changed.</div>
            </div>

            <div class="mb-3">
              <label class="form-label">Phone Number</label>
              <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone_number) }}" readonly disabled />
              <div class="form-text">Phone number is locked and cannot be changed.</div>
            </div>

            <div class="mb-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">About</label>
              <textarea name="about" class="form-control" rows="3">{{ old('about', $user->about) }}</textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4">{{ old('description', $user->description) }}</textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" />
            </div>

            <div class="d-flex justify-content-end">
              <button class="btn btn-primary">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
