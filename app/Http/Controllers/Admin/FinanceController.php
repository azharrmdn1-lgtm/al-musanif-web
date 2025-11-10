<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $finances = Finance::all();
        return view('admin.finances.index', compact('finances'));
    }

    public function create()
    {
        return view('admin.finances.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric',
            'description' => 'required',
            'date' => 'required|date',
        ]);

        Finance::create($request->all());

        return redirect()->route('admin.finances.index')
            ->with('success', 'Finance created successfully.');
    }

    public function show(Finance $finance)
    {
        return view('admin.finances.show', compact('finance'));
    }

    public function edit(Finance $finance)
    {
        return view('admin.finances.edit', compact('finance'));
    }

    public function update(Request $request, Finance $finance)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric',
            'description' => 'required',
            'date' => 'required|date',
        ]);

        $finance->update($request->all());

        return redirect()->route('admin.finances.index')
            ->with('success', 'Finance updated successfully.');
    }

    public function destroy(Finance $finance)
    {
        $finance->delete();

        return redirect()->route('admin.finances.index')
            ->with('success', 'Finance deleted successfully.');
    }
}
