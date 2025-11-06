<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;

class FinanceController extends Controller
{
public function index()
    {
        // Total pemasukan
        $income = Transaction::where('type', 'income')->sum('amount');

        // Total pengeluaran
        $expense = Transaction::where('type', 'expense')->sum('amount');

        // Saldo
        $balance = $income - $expense;

        // Data chart
        $chartData = Transaction::selectRaw('MONTH(date) as month, type, SUM(amount) as total')
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get();

        $months = [];
        $incomes = [];
        $expenses = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = date("M", mktime(0, 0, 0, $m, 1));
            $incomes[] = $chartData->where('month', $m)->where('type', 'income')->sum('total');
            $expenses[] = $chartData->where('month', $m)->where('type', 'expense')->sum('total');
        }

        return view('Finance.index', compact('income', 'expense', 'balance', 'months', 'incomes', 'expenses'));
    }
}
