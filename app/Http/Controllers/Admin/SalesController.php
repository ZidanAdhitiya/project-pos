<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Carbon\Carbon;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('customer')
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('admin.sales.index', [
            'orders' => $orders,
            'customers' => $customers,
            'products' => $products,
            'today' => Carbon::today()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request)
    {
        // Base validation
        $data = $request->validate([
            'order_date' => ['required', 'date'],
            'walk_in' => ['nullable', 'boolean'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'type_payment' => ['required', 'in:cash,qris,transfer'],
            'percent_discount' => ['nullable', 'numeric', 'min:0'],
            'amount_discount' => ['nullable', 'numeric', 'min:0'],
            'input_payment' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.0001'],
            'items.*.order_price' => ['required', 'numeric', 'min:0'],
        ]);

        // Conditional: if not walk-in, customer is required
        if (!$request->boolean('walk_in')) {
            $request->validate([
                'customer_id' => ['required', 'exists:customers,id'],
            ]);
        }

        // Calculate totals
        $totalBefore = 0;
        foreach ($data['items'] as $it) {
            $line = (float)$it['quantity'] * (float)$it['order_price'];
            $totalBefore += $line;
        }
        $percentDiscount = (float)($data['percent_discount'] ?? 0);
        $amountDiscount = (float)($data['amount_discount'] ?? 0);
        if ($percentDiscount > 0) {
            $amountDiscount += $totalBefore * ($percentDiscount / 100);
        }
        $totalCost = max(0, $totalBefore - $amountDiscount);
        $inputPayment = (float)($data['input_payment'] ?? 0);
        $returnPayment = max(0, $inputPayment - $totalCost);

        // Generate order number (simple incremental by date)
        $prefix = Carbon::parse($data['order_date'])->format('Ymd');
        $seq = (Order::whereDate('order_date', $data['order_date'])->count() + 1);
        $orderNumber = 'SO-' . $prefix . '-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);

        $order = new Order();
        $order->order_date = $data['order_date'];
        $order->order_number = $orderNumber;
        $order->customer_id = $request->boolean('walk_in') ? null : ($data['customer_id'] ?? null);
        $order->total_cost_before = $totalBefore;
        $order->percent_discount = $percentDiscount;
        $order->amount_discount = $amountDiscount;
        $order->input_payment = $inputPayment;
        $order->return_payment = $returnPayment;
        $order->total_cost = $totalCost;
        $order->status = 'paid';
        $order->type_payment = $data['type_payment'] ?? null;
        $order->save();

        foreach ($data['items'] as $it) {
            $oi = new OrderItem();
            $oi->order_id = $order->id;
            $oi->product_id = $it['product_id'];
            $oi->quantity = $it['quantity'];
            $oi->order_price = $it['order_price'];
            $oi->total_price = (float)$it['quantity'] * (float)$it['order_price'];
            $oi->save();
        }

        return redirect()->route('admin.sales.show', $order)->with('status', 'Sale created successfully.');
    }

    public function transactions(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $orders = Order::with('customer')
            ->when($q, function ($qry) use ($q) {
                $qry->where('order_number', 'like', "%{$q}%")
                    ->orWhereHas('customer', function ($c) use ($q) {
                        $c->where('name', 'like', "%{$q}%");
                    });
            })
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.sales.transactions', [
            'orders' => $orders,
            'q' => $q,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'orderItems.product']);
        return view('admin.sales.show', compact('order'));
    }

    public function print(Order $order)
    {
        $order->load(['customer', 'orderItems.product']);
        return view('admin.sales.print', compact('order'));
    }
}
