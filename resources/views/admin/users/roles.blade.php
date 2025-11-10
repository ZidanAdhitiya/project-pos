@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 col-lg-8">
      <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Manage Roles</h5>
          <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
        <div class="card-body">
          @if (session('status'))
            <div class="alert alert-info">{{ session('status') }}</div>
          @endif

          <form method="POST" action="{{ route('admin.users.roles.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label class="form-label">Available Roles</label>
              <div class="d-flex flex-column gap-2">
                @foreach($availableRoles as $role)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="role_{{ $role }}" name="roles[]" value="{{ $role }}"
                    {{ in_array($role, $currentRoles) ? 'checked' : '' }} />
                  <label class="form-check-label" for="role_{{ $role }}">{{ ucfirst($role) }}</label>
                </div>
                @endforeach
              </div>
            </div>

            <div class="d-flex justify-content-end">
              <button class="btn btn-primary">Save Roles</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
