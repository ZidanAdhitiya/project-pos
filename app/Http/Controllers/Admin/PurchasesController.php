<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use Carbon\Carbon;

class PurchasesController extends Controller
{
    public function index(Request $request)
    {
        $purchases = Purchase::with('supplier')
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('admin.purchases.index', [
            'purchases' => $purchases,
            'suppliers' => $suppliers,
            'products' => $products,
            'today' => Carbon::today()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_date' => ['required', 'date'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'type_payment' => ['required', 'in:cash,qris,transfer'],
            'description' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.0001'],
            'items.*.purchase_price' => ['required', 'numeric', 'min:0'],
        ]);

        // Calculate total
        $total = 0;
        foreach ($data['items'] as $it) {
            $total += (float)$it['quantity'] * (float)$it['purchase_price'];
        }

        // Generate purchase number
        $prefix = Carbon::parse($data['purchase_date'])->format('Ymd');
        $seq = (Purchase::whereDate('purchase_date', $data['purchase_date'])->count() + 1);
        $purchaseNumber = 'PO-' . $prefix . '-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);

        $purchase = new Purchase();
        $purchase->purchase_date = $data['purchase_date'];
        $purchase->purchase_number = $purchaseNumber;
        $purchase->supplier_id = $data['supplier_id'] ?? null;
        $purchase->total_cost = $total;
        $purchase->status = 'received';
        $purchase->description = $data['description'] ?? null;
        $purchase->type_payment = $data['type_payment'] ?? null;
        $purchase->save();

        foreach ($data['items'] as $it) {
            $pi = new PurchaseItem();
            $pi->purchase_id = $purchase->id;
            $pi->product_id = $it['product_id'];
            $pi->quantity = $it['quantity'];
            $pi->purchase_price = $it['purchase_price'];
            $pi->total_price = (float)$it['quantity'] * (float)$it['purchase_price'];
            $pi->save();

            // Update stock on product
            Product::where('id', $it['product_id'])->update([
                'base_stock' => \DB::raw('base_stock + ' . (float)$it['quantity'])
            ]);
        }

        return redirect()->route('admin.purchases.show', $purchase)->with('status', 'Purchase recorded and stock updated.');
    }

    public function transactions(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $purchases = Purchase::with('supplier')
            ->when($q, function ($qry) use ($q) {
                $qry->where('purchase_number', 'like', "%{$q}%")
                    ->orWhereHas('supplier', function ($s) use ($q) {
                        $s->where('name', 'like', "%{$q}%");
                    });
            })
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.purchases.transactions', [
            'purchases' => $purchases,
            'q' => $q,
        ]);
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'purchaseItems.product']);
        return view('admin.purchases.show', compact('purchase'));
    }

    public function print(Purchase $purchase)
    {
        $purchase->load(['supplier', 'purchaseItems.product']);
        return view('admin.purchases.print', compact('purchase'));
    }
}
