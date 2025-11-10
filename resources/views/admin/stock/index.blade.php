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
    <div class="col-12 col-xl-7">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Stock Opname</h6>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.stock.store') }}" id="opnameForm">
            @csrf
            <div class="row g-2 mb-2">
              <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="opname_date" class="form-control" value="{{ $today }}" required>
              </div>
              <div class="col-md-8">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="Optional">
              </div>
            </div>

            <div id="items">
              <div class="row g-2 align-items-end mb-2 item-row">
                <div class="col-md-5">
                  <label class="form-label">Product</label>
                  <select class="form-select product-select" name="items[0][product_id]" required>
                    <option value="" selected disabled>Choose product</option>
                    @foreach($products as $p)
                      <option value="{{ $p->id }}" data-stock="{{ $p->base_stock }}">{{ $p->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label">System Stock</label>
                  <input type="number" step="0.0001" name="items[0][system_stock]" class="form-control system-input" value="0" readonly>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Physical Stock</label>
                  <input type="number" step="0.0001" min="0" name="items[0][physical_stock]" class="form-control physical-input" value="0" required>
                </div>
                <div class="col-md-1 text-end">
                  <button type="button" class="btn btn-link text-danger p-0 remove-row" title="Remove">&times;</button>
                </div>
                <div class="col-12">
                  <input type="text" name="items[0][description_detail]" class="form-control" placeholder="Detail (optional)">
                </div>
              </div>
            </div>

            <div class="mb-3">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="addItem">Add Row</button>
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="applyAdjust" name="apply_adjustment" value="1">
              <label class="form-check-label" for="applyAdjust">Apply Stock Adjustment (update product stock by difference)</label>
            </div>

            <div class="d-flex justify-content-end">
              <button class="btn btn-primary">Save Opname</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-5">
      <div class="card shadow-sm h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Recent Opnames</h6>
          <a href="{{ route('admin.stock.opnames') }}" class="btn btn-sm btn-outline-secondary">All Opnames</a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>No</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                @forelse($opnames as $i => $o)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><a href="{{ route('admin.stock.show', $o) }}">{{ $o->opname_number }}</a></td>
                    <td>{{ $o->opname_date }}</td>
                  </tr>
                @empty
                  <tr><td colspan="3" class="text-center text-muted">No opnames</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  let index = 0;
  const items = document.getElementById('items');
  document.getElementById('addItem').addEventListener('click', function(){
    index++;
    const tpl = document.querySelector('.item-row');
    const clone = tpl.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(el => {
      if (el.classList.contains('product-select')) {
        el.name = `items[${index}][product_id]`;
        el.selectedIndex = 0;
      } else if (el.classList.contains('system-input')) {
        el.name = `items[${index}][system_stock]`;
        el.value = '0';
      } else if (el.classList.contains('physical-input')) {
        el.name = `items[${index}][physical_stock]`;
        el.value = '0';
      } else if (el.getAttribute('name')?.includes('[description_detail]')) {
        el.name = `items[${index}][description_detail]`;
        el.value = '';
      }
    });
    items.appendChild(clone);
    bindRow(clone);
  });

  function bindRow(row){
    const sel = row.querySelector('.product-select');
    const sys = row.querySelector('.system-input');
    row.querySelector('.remove-row').addEventListener('click', function(){
      if (document.querySelectorAll('.item-row').length > 1) row.remove();
    });
    sel.addEventListener('change', function(){
      const stock = this.selectedOptions[0]?.getAttribute('data-stock') || '0';
      sys.value = stock;
    });
  }
  document.querySelectorAll('.item-row').forEach(bindRow);
})();
</script>
@endsection
