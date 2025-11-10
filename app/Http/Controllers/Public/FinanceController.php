<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Finance;

class FinanceController extends Controller
{
    public function index()
    {
        $incomes = Finance::where('type', 'income')->get();
        $expenses = Finance::where('type', 'expense')->get();
        return view('public.finances.index', compact('incomes', 'expenses'));
    }
}
