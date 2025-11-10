<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cash;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CashController extends Controller
{
    public function index(Request $request)
    {
        $balance = (float) (Cash::sum('amount'));
        $transactions = Transaction::with(['cash', 'category'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
        $cashes = Cash::orderBy('name')->get();
        $categories = TransactionCategory::orderBy('name')->get();

        return view('admin.cash.index', compact('balance', 'transactions', 'cashes', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'cash_id' => ['required', 'exists:cash,id'],
            'transaction_category_id' => ['required', 'exists:transaction_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data) {
            $cat = TransactionCategory::find($data['transaction_category_id']);
            $isOut = strtolower((string)($cat->parent_type ?? '')) === 'out';
            $t = new Transaction();
            $t->date = $data['date'];
            $t->cash_id = $data['cash_id'];
            $t->transaction_category_id = $data['transaction_category_id'] ?? null;
            $t->name = $data['name'];
            // transactions.amount column is unsigned; store absolute value
            $t->amount = $data['amount'];
            $t->description = $data['description'] ?? null;
            $t->save();

            // Update cash balance
            Cash::where('id', $data['cash_id'])->update([
                'amount' => DB::raw('amount ' . ($isOut ? '-' : '+') . ' ' . (float)$data['amount'])
            ]);
        });

        return back()->with('status', 'Transaction recorded.');
    }

    public function transactions(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $cashId = $request->get('cash_id');
        $catId = $request->get('transaction_category_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $query = Transaction::with(['cash', 'category'])
            ->when($q, function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%");
            })
            ->when($cashId, function ($qry) use ($cashId) {
                $qry->where('cash_id', $cashId);
            })
            ->when($catId, function ($qry) use ($catId) {
                $qry->where('transaction_category_id', $catId);
            })
            ->when($dateFrom, function ($qry) use ($dateFrom) {
                $qry->whereDate('date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($qry) use ($dateTo) {
                $qry->whereDate('date', '<=', $dateTo);
            })
            ->orderByDesc('date')
            ->orderByDesc('id');

        $transactions = $query->paginate(20)->withQueryString();

        $balance = (float) (Cash::sum('amount'));
        $cashes = Cash::orderBy('name')->get();
        $categories = TransactionCategory::orderBy('name')->get();

        return view('admin.cash.transactions', compact('transactions', 'balance', 'q', 'cashes', 'categories', 'cashId', 'catId', 'dateFrom', 'dateTo'));
    }

    public function print(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $cashId = $request->get('cash_id');
        $catId = $request->get('transaction_category_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $transactions = Transaction::with(['cash', 'category'])
            ->when($q, function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%");
            })
            ->when($cashId, function ($qry) use ($cashId) {
                $qry->where('cash_id', $cashId);
            })
            ->when($catId, function ($qry) use ($catId) {
                $qry->where('transaction_category_id', $catId);
            })
            ->when($dateFrom, function ($qry) use ($dateFrom) {
                $qry->whereDate('date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($qry) use ($dateTo) {
                $qry->whereDate('date', '<=', $dateTo);
            })
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        // Totals
        $totalIn = 0; $totalOut = 0;
        foreach ($transactions as $t) {
            $isOut = strtolower((string)($t->category?->parent_type)) === 'out';
            if ($isOut) { $totalOut += (float)$t->amount; } else { $totalIn += (float)$t->amount; }
        }

        return view('admin.cash.print', [
            'transactions' => $transactions,
            'q' => $q,
            'cashId' => $cashId,
            'catId' => $catId,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
        ]);
    }

    public function pdf(Request $request)
    {
        $q = trim((string)$request->get('q', ''));
        $cashId = $request->get('cash_id');
        $catId = $request->get('transaction_category_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $transactions = Transaction::with(['cash', 'category'])
            ->when($q, function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%");
            })
            ->when($cashId, function ($qry) use ($cashId) {
                $qry->where('cash_id', $cashId);
            })
            ->when($catId, function ($qry) use ($catId) {
                $qry->where('transaction_category_id', $catId);
            })
            ->when($dateFrom, function ($qry) use ($dateFrom) {
                $qry->whereDate('date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($qry) use ($dateTo) {
                $qry->whereDate('date', '<=', $dateTo);
            })
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $totalIn = 0; $totalOut = 0;
        foreach ($transactions as $t) {
            $isOut = strtolower((string)($t->category?->parent_type)) === 'out';
            if ($isOut) { $totalOut += (float)$t->amount; } else { $totalIn += (float)$t->amount; }
        }

        $pdf = Pdf::loadView('admin.cash.pdf', [
            'transactions' => $transactions,
            'q' => $q,
            'cashId' => $cashId,
            'catId' => $catId,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
        ])->setPaper('a4', 'portrait');

        $fileName = 'cash-transactions';
        if ($dateFrom || $dateTo) {
            $fileName .= '-' . ($dateFrom ?: 'start') . '_to_' . ($dateTo ?: 'end');
        }
        $fileName .= '.pdf';

        return $pdf->download($fileName);
    }
}
