<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
public function index(Request $request)
{
    
    $query = Transaction::with('product');

    // filter tanggal
    if ($request->filled('start_date')) {
        $query->whereDate('date', '>=', $request->start_date);
    }
    if ($request->filled('end_date')) {
        $query->whereDate('date', '<=', $request->end_date);
    }

    // filter produk
    if ($request->filled('product_id')) {
        $query->where('product_id', $request->product_id);
    }

    // filter jenis transaksi
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    $transactions = $query->orderBy('date')->paginate(10)->withQueryString();

    // produk untuk filter dropdown
    $products = Product::orderBy('name')->get();

    return view('transactions.index', compact('transactions', 'products'));
}

    // Form tambah transaksi
    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('transactions.create', compact('products'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'type' => 'required|in:income,expense',
        'quantity' => 'required|integer|min:1',
        'date' => 'required|date',
        'description' => 'nullable|string',
    ]);

    $product = Product::findOrFail($validated['product_id']);

    // Jika transaksi pengeluaran (barang masuk)
    if ($validated['type'] === 'expense') {
        $product->increment('stock', $validated['quantity']);
        $price = $product->purchase_price;
    }
    // Jika transaksi pemasukan (barang keluar)
    else {
        if ($product->stock < $validated['quantity']) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Stok produk tidak mencukupi! Stok saat ini: ' . $product->stock);
        }

        $product->decrement('stock', $validated['quantity']);
        $price = $product->selling_price;
    }

    $amount = $price * $validated['quantity'];

    Transaction::create([
        'product_id' => $validated['product_id'],
        'type' => $validated['type'],
        'quantity' => $validated['quantity'],
        'amount' => $amount,
        'date' => $validated['date'],
        'description' => $validated['description'],
    ]);

    return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan!');
}




public function edit(Transaction $transaction)
{
    $products = Product::orderBy('name')->get();
    return view('transactions.edit', compact('transaction','products'));
}

public function update(Request $request, Transaction $transaction)
{
    $data = $request->validate([
        'product_id' => 'required|exists:products,id',
        'type' => 'required|in:income,expense',
        'quantity' => 'required|integer|min:1',
        'date' => 'required|date',
        'description' => 'nullable|string',
    ]);

    $product = Product::findOrFail($data['product_id']);
    $data['amount'] = $product->unit_price * $data['quantity']; // otomatis hitung

    $transaction->update($data);

    return redirect()->route('transactions.index')->with('success','Transaksi diperbarui.');
}

public function finance()
{

    $income = Transaction::where('type', 'income')->sum('amount');
    $expense = Transaction::where('type', 'expense')->sum('amount');
    $balance = $income - $expense;

    $totalTransactions = Transaction::count();
    $totalProductsSold = Transaction::where('type', 'income')->sum('quantity');

    return view('dashboard', compact(
        'income',
        'expense',
        'balance',
        'totalTransactions',
        'totalProductsSold'
    ));
    $income = Transaction::where('type', 'income')->sum('amount');
    $expense = Transaction::where('type', 'expense')->sum('amount');
    $balance = $income - $expense;

    $transactions = Transaction::with('product')
        ->orderBy('date', 'desc')
        ->take(5)
        ->get();

    // ambil data bulanan untuk chart
    $chartData = Transaction::selectRaw('MONTH(date) as month, type, SUM(amount) as total')
        ->groupBy('month', 'type')
        ->orderBy('month')
        ->get();

    // siapkan array untuk chart
    $months = [];
    $incomes = [];
    $expenses = [];

    for ($m = 1; $m <= 12; $m++) {
        $months[] = date("M", mktime(0, 0, 0, $m, 1));
        $incomes[] = $chartData->where('month', $m)->where('type', 'income')->sum('total');
        $expenses[] = $chartData->where('month', $m)->where('type', 'expense')->sum('total');
    }

    return view('dashboard', compact('income', 'expense', 'balance', 'transactions', 'months', 'incomes', 'expenses'));
}
public function destroy($id)
{
    $transaction = \App\Models\Transaction::findOrFail($id);
    $transaction->delete();

    return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus!');
}

    public function dashboard()
    {
        $totalTransactions = Transaction::count();
        $income = Transaction::where('type', 'income')->sum('amount');
        $expense = Transaction::where('type', 'expense')->sum('amount');
        $totalProductsSold = Transaction::where('type', 'income')->sum('quantity');

        // Ambil transaksi terbaru
        $transactions = Transaction::with('product')->orderBy('date')->limit(5)->get();

        // Data chart
        $months = [];
        $incomes = [];
        $expensesChart = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = \Carbon\Carbon::create()->month($i)->format('M');
            $incomes[] = Transaction::where('type', 'income')->whereMonth('date', $i)->sum('amount');
            $expensesChart[] = Transaction::where('type', 'expense')->whereMonth('date', $i)->sum('amount');
        }

        return view('dashboard', compact(
            'totalTransactions', 'income', 'expense', 'totalProductsSold',
            'transactions', 'months', 'incomes', 'expensesChart'
        ));
    }
}


