@extends('layouts.hope')

@section('content')
<div class="container-fluid">
  <div class="row g-3">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Stock Opnames</h6>
          <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Search number">
            <button class="btn btn-sm btn-outline-secondary">Search</button>
          </form>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>No</th>
                  <th>Date</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @forelse($opnames as $i => $o)
                  <tr>
                    <td>{{ $opnames->firstItem() + $i }}</td>
                    <td>{{ $o->opname_number }}</td>
                    <td>{{ $o->opname_date }}</td>
                    <td><a href="{{ route('admin.stock.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted">No opnames</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{ $opnames->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
