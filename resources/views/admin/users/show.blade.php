@extends('layouts.hope')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">User Detail</h5>
    <div class="btn-group btn-group-sm">
      <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-secondary">Edit</a>
      <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">Delete</button>
      <a href="{{ route('admin.users.roles', $user) }}" class="btn btn-outline-primary">Roles</a>
    </div>
  </div>
  <div class="card-body">
    <dl class="row">
      <dt class="col-sm-3">Name</dt>
      <dd class="col-sm-9">{{ $user->name }}</dd>

      <dt class="col-sm-3">Username</dt>
      <dd class="col-sm-9">{{ $user->username }}</dd>

      <dt class="col-sm-3">Email</dt>
      <dd class="col-sm-9">{{ $user->email }}</dd>

      <dt class="col-sm-3">Status</dt>
      <dd class="col-sm-9">{{ $user->status ?? '-' }}</dd>

      <dt class="col-sm-3">Phone</dt>
      <dd class="col-sm-9">{{ $user->phone_number ?? '-' }}</dd>

      <dt class="col-sm-3">WhatsApp</dt>
      <dd class="col-sm-9">{{ $user->wa_number ?? '-' }}</dd>

      <dt class="col-sm-3">Address</dt>
      <dd class="col-sm-9">{{ $user->address ?? '-' }}</dd>

      <dt class="col-sm-3">About</dt>
      <dd class="col-sm-9">{{ $user->about ?? '-' }}</dd>

      <dt class="col-sm-3">Description</dt>
      <dd class="col-sm-9">{{ $user->description ?? '-' }}</dd>
    </dl>
  </div>
  <!-- Delete Modal -->
  <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteUserModalLabel{{ $user->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteUserModalLabel{{ $user->id }}">Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete user <strong>{{ $user->name }}</strong>?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Delete</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
