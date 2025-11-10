<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Activity;
use App\Models\Finance;

class HomeController extends Controller
{
    public function index()
    {
        $activities = Activity::latest()->take(5)->get();
        $income = Finance::where('type', 'income')->sum('amount');
        $expense = Finance::where('type', 'expense')->sum('amount');
        $financialSummary = $income - $expense;

        try {
            $date = now();
            $response = \Illuminate\Support\Facades\Http::get("https://api.myquran.com/v2/sholat/jadwal/0228/{$date->year}/{$date->month}/{$date->day}");
            $prayerTimes = $response->json()['data']['jadwal'];
        } catch (\Exception $e) {
            $prayerTimes = [];
        }

        return view('home', compact('activities', 'financialSummary', 'prayerTimes'));
    }
}
