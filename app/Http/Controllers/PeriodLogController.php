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

        if ($latestLog) {
            $nextPeriod = Carbon::parse($latestLog->start_date)->addDays(28);
            $daysRemaining = $nowJakarta->copy()->startOfDay()->diffInDays($nextPeriod->startOfDay(), false);
            $fertileStart = Carbon::parse($latestLog->start_date)->addDays(11);
            $fertileEnd = Carbon::parse($latestLog->start_date)->addDays(16);
        }

        $startOfWeek = $nowJakarta->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $endOfWeek = $nowJakarta->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();

        $rawMoods = MoodLog::where('user_id', Auth::id())
            ->whereBetween('log_date', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->get();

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
            'weeklyMoodsFromDb',
            'todayMoodFromDb'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'symptoms' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        PeriodLog::create([
            'user_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'symptoms' => $request->symptoms,
            'notes' => $request->notes,
        ]);

        return redirect()->route('dashboard')->with('success', 'Catatan siklus berhasil disimpan ke cloud!');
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

        return response()->json(['status' => 'saved', 'mood' => $request->mood]);
    }

    public function destroy(PeriodLog $periodLog)
    {
        if ($periodLog->user_id !== Auth::id()) {
            abort(403);
        }

        $periodLog->delete();
        return redirect()->route('dashboard')->with('success', 'Riwayat siklus berhasil dihapus.');
    }

    public function adminDashboard()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin!');
        }

        $totalUsers = User::where('role', 'user')->count();
        $totalLogs = PeriodLog::count();
        $users = User::where('role', 'user')->latest()->get();
        $tips = HealthTip::latest()->get();

        return view('admin.dashboard', compact('totalUsers', 'totalLogs', 'users', 'tips'));
    }

    public function storeTip(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        HealthTip::create($request->only('title', 'content'));
        return redirect()->route('admin.dashboard')->with('success', 'Tips kesehatan berhasil dipublikasikan ke pengguna!');
    }

    public function destroyUser(User $user)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $user->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function destroyTip($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        HealthTip::findOrFail($id)->delete();

        return back()->with('success', 'Tips kesehatan berhasil dihapus!');
    }
}
