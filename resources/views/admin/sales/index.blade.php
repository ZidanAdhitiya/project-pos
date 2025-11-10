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
    <div class="col-12 col-xl-6">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">New Sale (PoS)</h6>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.sales.store') }}" id="saleForm">
            @csrf
            <div class="row g-2 mb-2">
              <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="order_date" class="form-control" value="{{ $today }}" required>
              </div>
              <div class="col-md-5">
                <label class="form-label">Customer</label>
                <select name="customer_id" id="customerSelect" class="form-select" disabled>
                  <option value="" selected disabled>Choose customer</option>
                  @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 d-flex align-items-end">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="walkInCheckbox" name="walk_in" value="1" checked>
                  <label class="form-check-label" for="walkInCheckbox">Walk-in</label>
                </div>
              </div>
            </div>

            <div class="mb-2">
              <label class="form-label">Payment Method</label>
              <select name="type_payment" class="form-select">
                <option value="cash">Cash</option>
                <option value="qris">QRIS</option>
                <option value="transfer">Transfer</option>
              </select>
            </div>

            <div id="items">
              <div class="row g-2 align-items-end mb-2 item-row">
                <div class="col-md-6">
                  <label class="form-label">Product</label>
                  <select class="form-select product-select" name="items[0][product_id]" required>
                    <option value="" selected disabled>Choose product</option>
                    @foreach($products as $p)
                      <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Qty</label>
                  <input type="number" step="0.0001" min="0.0001" name="items[0][quantity]" class="form-control qty-input" value="1">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Price</label>
                  <input type="number" step="0.01" min="0" name="items[0][order_price]" class="form-control price-input" value="0">
                </div>
              </div>
            </div>

            <div class="mb-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="addItem">Add Item</button>
            </div>

            <div class="row g-2 mb-2">
              <div class="col-md-4">
                <label class="form-label">% Discount</label>
                <input type="number" step="0.01" min="0" name="percent_discount" class="form-control" value="0">
              </div>
              <div class="col-md-4">
                <label class="form-label">Amount Discount</label>
                <input type="number" step="0.01" min="0" name="amount_discount" class="form-control" value="0">
              </div>
              <div class="col-md-4">
                <label class="form-label">Payment</label>
                <input type="number" step="0.01" min="0" name="input_payment" class="form-control" value="0">
              </div>
            </div>

            <div class="d-flex justify-content-end">
              <button class="btn btn-primary">Create Sale</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-6">
      <div class="card shadow-sm h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Recent Sales</h6>
          <a href="{{ route('admin.sales.transactions') }}" class="btn btn-sm btn-outline-secondary">All Transactions</a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Order No</th>
                  <th>Date</th>
                  <th>Customer</th>
                  <th>Total</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @forelse($orders as $i => $o)
                  <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $o->order_number }}</td>
                    <td>{{ $o->order_date }}</td>
                    <td>{{ $o->customer?->name ?? 'Walk-in' }}</td>
                    <td>{{ number_format($o->total_cost, 2) }}</td>
                    <td>
                      <a href="{{ route('admin.sales.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a>
                      <a href="{{ route('admin.sales.print', $o) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Print</a>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="text-center text-muted">No sales</td></tr>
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
  document.getElementById('addItem').addEventListener('click', function(){
    index++;
    const tpl = document.querySelector('.item-row');
    const clone = tpl.cloneNode(true);
    clone.querySelectorAll('input, select').forEach(el => {
      if (el.classList.contains('product-select')) {
        el.name = `items[${index}][product_id]`;
        el.selectedIndex = 0;
      } else if (el.classList.contains('qty-input')) {
        el.name = `items[${index}][quantity]`;
        el.value = '1';
      } else if (el.classList.contains('price-input')) {
        el.name = `items[${index}][order_price]`;
        el.value = '0';
      }
    });
    document.getElementById('items').appendChild(clone);
  });

  // Walk-in toggle
  const walkIn = document.getElementById('walkInCheckbox');
  const customerSelect = document.getElementById('customerSelect');
  function applyWalkInState(){
    if (walkIn.checked) {
      customerSelect.value = '';
      customerSelect.disabled = true;
      customerSelect.removeAttribute('required');
    } else {
      customerSelect.disabled = false;
      customerSelect.setAttribute('required', 'required');
    }
  }
  walkIn.addEventListener('change', applyWalkInState);
  applyWalkInState();
})();
</script>
@endsection
