<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FridayImam;
use Carbon\Carbon;

class FridayImamController extends Controller
{
    public function index()
    {
        $upcomingImam = FridayImam::where('date', '>=', Carbon::today())->orderBy('date', 'asc')->first();
        $pastImams = FridayImam::where('date', '<', Carbon::today())->orderBy('date', 'desc')->get();

        return view('public.friday_imams.index', compact('upcomingImam', 'pastImams'));
    }
}
