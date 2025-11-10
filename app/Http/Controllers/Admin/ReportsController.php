<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Purchase;
use App\Models\Transaction;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::today()->subDays(29)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::today()->format('Y-m-d'));

        // Sales by date
        $sales = Order::selectRaw('order_date as d, SUM(total_cost) as total')
            ->whereDate('order_date', '>=', $dateFrom)
            ->whereDate('order_date', '<=', $dateTo)
            ->groupBy('order_date')
            ->orderBy('order_date')
            ->get();
        // Purchases by date
        $purchases = Purchase::selectRaw('purchase_date as d, SUM(total_cost) as total')
            ->whereDate('purchase_date', '>=', $dateFrom)
            ->whereDate('purchase_date', '<=', $dateTo)
            ->groupBy('purchase_date')
            ->orderBy('purchase_date')
            ->get();

        $salesTotal = (float) Order::whereBetween('order_date', [$dateFrom, $dateTo])->sum('total_cost');
        $purchaseTotal = (float) Purchase::whereBetween('purchase_date', [$dateFrom, $dateTo])->sum('total_cost');
        $profit = $salesTotal - $purchaseTotal; // simplified P&L

        $recentTransactions = Transaction::with(['cash','category'])
            ->orderByDesc('date')->orderByDesc('id')->limit(10)->get();

        return view('admin.reports.index', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'sales' => $sales,
            'purchases' => $purchases,
            'salesTotal' => $salesTotal,
            'purchaseTotal' => $purchaseTotal,
            'profit' => $profit,
            'recentTransactions' => $recentTransactions,
        ]);
    }

    public function pdf(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::today()->subDays(29)->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::today()->format('Y-m-d'));

        $sales = Order::selectRaw('order_date as d, SUM(total_cost) as total')
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->groupBy('order_date')
            ->orderBy('order_date')
            ->get();
        $purchases = Purchase::selectRaw('purchase_date as d, SUM(total_cost) as total')
            ->whereBetween('purchase_date', [$dateFrom, $dateTo])
            ->groupBy('purchase_date')
            ->orderBy('purchase_date')
            ->get();

        $salesTotal = (float) Order::whereBetween('order_date', [$dateFrom, $dateTo])->sum('total_cost');
        $purchaseTotal = (float) Purchase::whereBetween('purchase_date', [$dateFrom, $dateTo])->sum('total_cost');
        $profit = $salesTotal - $purchaseTotal;

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'sales' => $sales,
            'purchases' => $purchases,
            'salesTotal' => $salesTotal,
            'purchaseTotal' => $purchaseTotal,
            'profit' => $profit,
        ])->setPaper('a4', 'portrait');

        $file = 'reports-'.$dateFrom.'_to_'.$dateTo.'.pdf';
        return $pdf->download($file);
    }
}
