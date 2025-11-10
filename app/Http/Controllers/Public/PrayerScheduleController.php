<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PrayerScheduleController extends Controller
{
    public function index()
    {
        try {
            $date = now();
            $response = \Illuminate\Support\Facades\Http::get("https://api.myquran.com/v2/sholat/jadwal/0228/{$date->year}/{$date->month}/{$date->day}");
            $prayerTimes = $response->json()['data']['jadwal'];
        } catch (\Exception $e) {
            $prayerTimes = [];
        }

        return view('public.prayer_schedule.index', compact('prayerTimes'));
    }
}
