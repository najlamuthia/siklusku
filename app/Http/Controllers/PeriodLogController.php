<?php

namespace App\Http\Controllers;

use App\Models\HealthTip;
use App\Models\MoodLog;
use App\Models\PeriodLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeriodLogController extends Controller
{
        public function index()
    {
        // Pengecekan: Jika Admin, langsung alihkan ke Panel Admin
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $nowJakarta = Carbon::now('Asia/Jakarta');

        $logs = PeriodLog::where('user_id', Auth::id())
            ->orderBy('start_date', 'desc')
            ->get();

        $tips = HealthTip::latest()->get();

        $latestLog = $logs->first();
        $nextPeriod = null;
        $daysRemaining = null;
        $fertileStart = null;
        $fertileEnd = null;

        // Kumpulkan semua tanggal haid & masa subur (format Y-m-d) untuk kalender 1 tahun penuh
        $periodDates = [];
        $fertileDates = [];

        foreach ($logs as $log) {
            $start = Carbon::parse($log->start_date)->startOfDay();
            $end = $log->end_date
                ? Carbon::parse($log->end_date)->startOfDay()
                : $start->copy()->addDays(5);

            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                $periodDates[] = $d->format('Y-m-d');
            }

            // Masa subur tiap siklus (hari ke-11 s.d. ke-16 dari hari pertama haid)
            $fStart = $start->copy()->addDays(11);
            $fEnd = $start->copy()->addDays(16);
            for ($d = $fStart->copy(); $d->lte($fEnd); $d->addDay()) {
                $fertileDates[] = $d->format('Y-m-d');
            }
        }

        if ($latestLog) {
            $latestStart = Carbon::parse($latestLog->start_date)->startOfDay();
            $nextPeriod = $latestStart->copy()->addDays(28);
            $daysRemaining = $nowJakarta->copy()->startOfDay()->diffInDays($nextPeriod, false);
            $fertileStart = $latestStart->copy()->addDays(11);
            $fertileEnd = $latestStart->copy()->addDays(16);

            // Proyeksi siklus & masa subur untuk 12 bulan ke depan di kalender tahunan
            for ($cycle = 1; $cycle <= 12; $cycle++) {
                $projStart = $latestStart->copy()->addDays(28 * $cycle);
                for ($d = 0; $d < 5; $d++) {
                    $periodDates[] = $projStart->copy()->addDays($d)->format('Y-m-d');
                }
                for ($d = 11; $d <= 16; $d++) {
                    $fertileDates[] = $projStart->copy()->addDays($d)->format('Y-m-d');
                }
            }
        }

        $periodDates = array_values(array_unique($periodDates));
        $fertileDates = array_values(array_unique($fertileDates));

        // Ambil riwayat mood 7 hari minggu ini (Senin - Minggu) dalam waktu Asia/Jakarta
        $startOfWeek = $nowJakarta->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $endOfWeek = $nowJakarta->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();

        $rawMoods = MoodLog::where('user_id', Auth::id())
            ->whereBetween('log_date', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->get();

        // Normalisasi key tanggal menjadi Y-m-d persis (menghindari bug 00:00:00 dari cast date)
        $moodMap = [];
        foreach ($rawMoods as $item) {
            $dateKey = Carbon::parse($item->log_date)->format('Y-m-d');
            $moodMap[$dateKey] = $item->mood;
        }

        $weeklyMoodsFromDb = [];
        for ($i = 0; $i < 7; $i++) {
            $dStr = $startOfWeek->copy()->addDays($i)->format('Y-m-d');
            $weeklyMoodsFromDb[] = $moodMap[$dStr] ?? null;
        }
        $todayMoodFromDb = $moodMap[$nowJakarta->format('Y-m-d')] ?? null;

        return view('dashboard', compact(
            'logs',
            'tips',
            'nextPeriod',
            'daysRemaining',
            'fertileStart',
            'fertileEnd',
            'periodDates',
            'fertileDates',
            'weeklyMoodsFromDb',
            'todayMoodFromDb'
        ));
    }
    public function storeMood(Request $request)
    {
        $request->validate([
            'mood' => 'required|in:happy,cramps,moody,tired',
        ]);

        $todayJakarta = Carbon::now('Asia/Jakarta')->format('Y-m-d');

        MoodLog::updateOrCreate(
            [
                'user_id'  => Auth::id(),
                'log_date' => $todayJakarta,
            ],
            [
                'mood' => $request->mood,
            ]
        );

        return response()->json([
            'status' => 'saved',
            'mood' => $request->mood,
            'date' => $todayJakarta,
        ]);
    }
}