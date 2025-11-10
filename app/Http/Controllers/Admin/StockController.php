<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use Carbon\Carbon;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::orderBy('name')->get(['id','name','base_stock']);
        $opnames = StockOpname::orderByDesc('opname_date')->orderByDesc('id')->limit(10)->get();

        return view('admin.stock.index', [
            'products' => $products,
            'opnames' => $opnames,
            'today' => Carbon::today()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'opname_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'apply_adjustment' => ['nullable', 'boolean'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.system_stock' => ['required', 'numeric'],
            'items.*.physical_stock' => ['required', 'numeric', 'min:0'],
            'items.*.description_detail' => ['nullable', 'string'],
        ]);

        $prefix = Carbon::parse($data['opname_date'])->format('Ymd');
        $seq = (StockOpname::whereDate('opname_date', $data['opname_date'])->count() + 1);
        $opnameNumber = 'SO-' . $prefix . '-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($data, $opnameNumber) {
            $opname = new StockOpname();
            $opname->opname_number = $opnameNumber;
            $opname->opname_date = $data['opname_date'];
            $opname->description = $data['description'] ?? null;
            $opname->save();

            $apply = (bool)($data['apply_adjustment'] ?? false);

            foreach ($data['items'] as $it) {
                $diff = (float)$it['physical_stock'] - (float)$it['system_stock'];

                $detail = new StockOpnameDetail();
                $detail->stock_opname_id = $opname->id;
                $detail->product_id = $it['product_id'];
                $detail->system_stock = $it['system_stock'];
                $detail->physical_stock = $it['physical_stock'];
                $detail->difference = $diff;
                $detail->description_detail = $it['description_detail'] ?? null;
                $detail->save();

                if ($apply && $diff != 0) {
                    Product::where('id', $it['product_id'])->update([
                        'base_stock' => DB::raw('base_stock + ' . $diff)
                    ]);
                }
            }
        });

        return redirect()->route('admin.stock.index')->with('status', 'Stock opname saved' . ($request->boolean('apply_adjustment') ? ' and adjustments applied.' : '.'));
    }

    public function opnames(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $opnames = StockOpname::when($q, function ($qry) use ($q) {
                $qry->where('opname_number', 'like', "%{$q}%");
            })
            ->orderByDesc('opname_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.stock.opnames', compact('opnames', 'q'));
    }

    public function show(StockOpname $opname)
    {
        $opname->load(['details']);
        $productMap = Product::whereIn('id', $opname->details->pluck('product_id')->all())
            ->pluck('name', 'id');

        return view('admin.stock.show', [
            'opname' => $opname,
            'productMap' => $productMap,
        ]);
    }
}
