<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FridayImam;
use Illuminate\Http\Request;

class FridayImamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $friday_imams = FridayImam::all();
        return view('admin.friday_imams.index', compact('friday_imams'));
    }

    public function create()
    {
        return view('admin.friday_imams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'imam_name' => 'required',
            'date' => 'required|date',
            'topic' => 'required',
        ]);

        FridayImam::create($request->all());

        return redirect()->route('admin.friday_imams.index')
            ->with('success', 'Friday Imam created successfully.');
    }

    public function show(FridayImam $fridayImam)
    {
        return view('admin.friday_imams.show', compact('fridayImam'));
    }

    public function edit(FridayImam $fridayImam)
    {
        return view('admin.friday_imams.edit', compact('fridayImam'));
    }

    public function update(Request $request, FridayImam $fridayImam)
    {
        $request->validate([
            'imam_name' => 'required',
            'date' => 'required|date',
            'topic' => 'required',
        ]);

        $fridayImam->update($request->all());

        return redirect()->route('admin.friday_imams.index')
            ->with('success', 'Friday Imam updated successfully.');
    }

    public function destroy(FridayImam $fridayImam)
    {
        $fridayImam->delete();

        return redirect()->route('admin.friday_imams.index')
            ->with('success', 'Friday Imam deleted successfully.');
    }
}
