<x-app-layout>
    <link href="https://googleapis.com" rel="stylesheet">

        <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .cycle-ring {
            background: conic-gradient(#f43f5e 0% 22%, #a855f7 22% 45%, #fbbf24 45% 65%, #e2e8f0 65% 100%);
        }
        @keyframes dance {
            0%, 100% { transform: translateY(0px) rotate(-6deg) scale(1, 1); }
            25% { transform: translateY(-10px) rotate(0deg) scale(0.96, 1.04); }
            50% { transform: translateY(0px) rotate(6deg) scale(1.03, 0.97); }
            75% { transform: translateY(-10px) rotate(0deg) scale(0.96, 1.04); }
        }
        @keyframes waveLeft {
            0%, 100% { transform: rotate(-15deg); }
            50% { transform: rotate(25deg); }
        }
        @keyframes waveRight {
            0%, 100% { transform: rotate(15deg); }
            50% { transform: rotate(-25deg); }
        }
        .animate-dance {
            animation: dance 1.4s ease-in-out infinite;
            transform-origin: bottom center;
        }
        .arm-left {
            animation: waveLeft 0.7s ease-in-out infinite;
            transform-origin: 24px 65px;
        }
        .arm-right {
            animation: waveRight 0.7s ease-in-out infinite;
            transform-origin: 96px 65px;
        }
                @keyframes weatherFloat {
            0% { transform: translateY(15px) scale(0.85); opacity: 0; }
            50% { opacity: 0.55; }
            100% { transform: translateY(-45px) scale(1.15); opacity: 0; }
        }
        @keyframes weatherRain {
            0% { transform: translateY(-20px); opacity: 0; }
            40% { opacity: 0.45; }
            100% { transform: translateY(55px); opacity: 0; }
        }
        @keyframes weatherTwinkle {
            0%, 100% { opacity: 0.15; transform: scale(0.85); }
            50% { opacity: 0.6; transform: scale(1.15); }
        }
        @keyframes cloudDrift {
            0%, 100% { transform: translateX(-8px); }
            50% { transform: translateX(8px); }
        }
    </style>
    @php
        $today = \Carbon\Carbon::now('Asia/Jakarta');
        $startOfWeek = $today->copy()->startOfWeek(\Carbon\Carbon::SUNDAY);

        $periodDates = [];
        $fertileDates = [];

        foreach ($logs as $l) {
            $s = \Carbon\Carbon::parse($l->start_date)->startOfDay();
            $durasi = 5;

            if ($l->end_date) {
                $e = \Carbon\Carbon::parse($l->end_date)->startOfDay();
                $selisih = (int) $s->diffInDays($e, false);
                if ($selisih >= 0 && $selisih <= 10) {
                    $durasi = $selisih + 1;
                }
            }

            for ($i = 0; $i < $durasi; $i++) {
                $periodDates[] = $s->copy()->addDays($i)->format('Y-m-d');
            }

            for ($f = 11; $f <= 16; $f++) {
                $fertileDates[] = $s->copy()->addDays($f)->format('Y-m-d');
            }
        }

        if ($logs->first()) {
            $latestStart = \Carbon\Carbon::parse($logs->first()->start_date)->startOfDay();
            for ($c = 1; $c <= 12; $c++) {
                $projStart = $latestStart->copy()->addDays(28 * $c);
                for ($d = 0; $d < 5; $d++) {
                    $periodDates[] = $projStart->copy()->addDays($d)->format('Y-m-d');
                }
                for ($f = 11; $f <= 16; $f++) {
                    $fertileDates[] = $projStart->copy()->addDays($f)->format('Y-m-d');
                }
            }
        }

        $periodDates = array_values(array_unique($periodDates));
        $fertileDates = array_values(array_diff(array_unique($fertileDates), $periodDates));

        $daysInMonth = $today->daysInMonth;
        $firstDayOfMonth = $today->copy()->startOfMonth()->dayOfWeek;
    @endphp


                <!-- Latar Belakang Pemandangan Alam (Langit Hangat, Awan, Bukit Hijau & Bunga) -->
    <div style="position: fixed; inset: 0; z-index: 0; background: linear-gradient(180deg, #f9dec9 0%, #fdebd8 55%, #e8f5d6 100%); pointer-events: none; overflow: hidden;">
        <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMax slice" style="width: 100%; height: 100%;">
            <!-- Awan Kiri Atas -->
            <g fill="#ffffff" fill-opacity="0.75">
                <circle cx="190" cy="140" r="28"/>
                <circle cx="225" cy="132" r="36"/>
                <circle cx="265" cy="142" r="26"/>
                <rect x="185" y="140" width="85" height="28" rx="14"/>
            </g>
            <!-- Awan Kanan Atas -->
            <g fill="#ffffff" fill-opacity="0.7">
                <circle cx="1140" cy="110" r="24"/>
                <circle cx="1172" cy="102" r="32"/>
                <circle cx="1208" cy="112" r="22"/>
                <rect x="1135" y="110" width="78" height="24" rx="12"/>
            </g>
            <!-- Awan Kecil Tengah -->
            <g fill="#ffffff" fill-opacity="0.55">
                <circle cx="760" cy="170" r="18"/>
                <circle cx="785" cy="164" r="24"/>
                <circle cx="812" cy="172" r="16"/>
                <rect x="756" y="170" width="60" height="18" rx="9"/>
            </g>

            <!-- Bukit Belakang (Hijau Zaitun Lembut) -->
            <path fill="#a3b18a" fill-opacity="0.55" d="M0,690 C280,610 560,720 880,650 C1150,590 1320,640 1440,670 L1440,900 L0,900 Z"/>

            <!-- Bukit Tengah (Hijau Meadow) -->
            <path fill="#84a955" d="M0,740 C340,670 690,780 1080,700 C1260,665 1370,695 1440,720 L1440,900 L0,900 Z"/>

            <!-- Pohon Pinus Kiri -->
            <g transform="translate(85, 610)">
                <rect x="26" y="95" width="12" height="35" fill="#7f5539"/>
                <polygon points="32,10 5,65 59,65" fill="#588157"/>
                <polygon points="32,35 0,98 64,98" fill="#3a5a40"/>
            </g>

            <!-- Pohon Pinus Kanan -->
            <g transform="translate(1260, 580) scale(1.15)">
                <rect x="26" y="95" width="12" height="40" fill="#7f5539"/>
                <polygon points="32,8 4,65 60,65" fill="#588157"/>
                <polygon points="32,34 -2,100 66,100" fill="#3a5a40"/>
            </g>

            <!-- Bukit Depan (Hijau Segar) -->
            <path fill="#a7c957" d="M0,800 C380,750 780,840 1200,775 C1330,755 1400,770 1440,785 L1440,900 L0,900 Z"/>

            <!-- Batu Kecil di Padang Rumput -->
            <ellipse cx="260" cy="835" rx="34" ry="16" fill="#9ca3af"/>
            <ellipse cx="1140" cy="845" rx="28" ry="13" fill="#9ca3af"/>

            <!-- Bunga-Bunga Liar Putih & Kuning di Bawah -->
            <g transform="translate(160, 825)">
                <circle cx="0" cy="-7" r="5" fill="#ffffff"/><circle cx="7" cy="0" r="5" fill="#ffffff"/>
                <circle cx="0" cy="7" r="5" fill="#ffffff"/><circle cx="-7" cy="0" r="5" fill="#ffffff"/>
                <circle cx="0" cy="0" r="4" fill="#facc15"/>
            </g>
            <g transform="translate(420, 850)">
                <circle cx="0" cy="-6" r="4.5" fill="#ffffff"/><circle cx="6" cy="0" r="4.5" fill="#ffffff"/>
                <circle cx="0" cy="6" r="4.5" fill="#ffffff"/><circle cx="-6" cy="0" r="4.5" fill="#ffffff"/>
                <circle cx="0" cy="0" r="3.5" fill="#fb7185"/>
            </g>
            <g transform="translate(990, 835)">
                <circle cx="0" cy="-7" r="5" fill="#ffffff"/><circle cx="7" cy="0" r="5" fill="#ffffff"/>
                <circle cx="0" cy="7" r="5" fill="#ffffff"/><circle cx="-7" cy="0" r="5" fill="#ffffff"/>
                <circle cx="0" cy="0" r="4" fill="#facc15"/>
            </g>
            <g transform="translate(1210, 820)">
                <circle cx="0" cy="-6" r="4.5" fill="#ffffff"/><circle cx="6" cy="0" r="4.5" fill="#ffffff"/>
                <circle cx="0" cy="6" r="4.5" fill="#ffffff"/><circle cx="-6" cy="0" r="4.5" fill="#ffffff"/>
                <circle cx="0" cy="0" r="3.5" fill="#fb7185"/>
            </g>
        </svg>
    </div>

    <!-- PENTING: Pembungkus agar semua kartu duduk di DEPAN background -->
    <div style="position: relative; z-index: 10;" class="min-h-screen py-6 px-4">
        <div class="max-w-4xl mx-auto space-y-6">

            <!-- Bar Navigasi Atas (Sejajar Kiri-Kanan) -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 4px 8px;">
                <a href="{{ url('/') }}" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;" class="font-bold text-xl tracking-tight text-gray-900">
                    <img src="{{ asset('logosiklus.png') }}" alt="Logo" style="width: 28px; height: 28px; object-fit: contain;">
                    <span>Siklus<span style="color: #fb7185;">Ku</span></span>
                </a>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <a href="{{ route('profile.edit') }}" style="color: #e11d48; background: rgba(255, 255, 255, 0.85); text-decoration: none;" class="text-xs font-bold px-4 py-2 rounded-full hover:bg-white transition">
                        Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: #fb7185; color: #ffffff; box-shadow: 0 4px 10px rgba(251, 113, 133, 0.35);" class="text-xs font-bold px-4 py-2 rounded-full hover:opacity-90 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>


            <!-- Header Profil & Strip Kalender Mingguan (#fb7185 & #dcff2e) -->
            <div style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p style="color: #fb7185;" class="text-xs font-extrabold uppercase tracking-wider">SiklusKu Cloud Tracker</p>
                        <h1 class="text-2xl font-extrabold text-gray-800">Hai, {{ Auth::user()->name }}! 👋</h1>
                    </div>
                    <span style="background: #fb7185; color: #ffffff;" class="text-xs font-extrabold px-3.5 py-1.5 rounded-full shadow-sm">
                        {{ $today->translatedFormat('F Y') }}
                    </span>
                </div>

                <!-- Strip 7 Hari (Indikator Hari Ini Bulat Pink) -->
                <div class="grid grid-cols-7 gap-2 text-center">
                    @for ($i = 0; $i < 7; $i++)
                        @php
                            $day = $startOfWeek->copy()->addDays($i);
                            $dateStr = $day->format('Y-m-d');
                            $isToday = $day->isSameDay($today);
                            $isPeriod = in_array($dateStr, $periodDates);
                            $isFertile = in_array($dateStr, $fertileDates);

                            // Tentukan teks keterangan otomatis saat tanggal diklik
                            $formattedDate = $day->translatedFormat('d M Y');
                            if ($isToday && $isPeriod) {
                                $statusInfo = $formattedDate . ' — Hari Ini • Sedang dalam Masa Haid';
                            } elseif ($isToday && $isFertile) {
                                $statusInfo = $formattedDate . ' — Hari Ini • Sedang dalam Masa Subur';
                            } elseif ($isToday) {
                                $statusInfo = $formattedDate . ' — Hari Ini • Siklus Normal';
                            } elseif ($isPeriod) {
                                $statusInfo = $formattedDate . ' — Hari Haid (Tercatat di Cloud)';
                            } elseif ($isFertile) {
                                $statusInfo = $formattedDate . ' — Perkiraan Masa Subur / Ovulasi';
                            } else {
                                $statusInfo = $formattedDate . ' — Hari Normal (Tidak ada catatan haid)';
                            }
                        @endphp
                        <button type="button" onclick="showWeekDateInfo('{{ $statusInfo }}', this)" class="week-day-btn flex flex-col items-center py-2 rounded-2xl hover:bg-rose-50/70 transition focus:outline-none">
                            <span style="{{ $isToday ? 'color: #fb7185;' : '' }}" class="text-[11px] font-bold uppercase {{ $isToday ? '' : 'text-gray-400' }}">
                                {{ $day->format('D')[0] }}
                            </span>
                            <span style="
                                width: 38px; height: 38px;
                                {{ $isToday ? 'background: #fb7185; color: #ffffff; box-shadow: 0 4px 10px rgba(251, 113, 133, 0.45);' : '' }}
                                {{ !$isToday && $isPeriod ? 'background: #ffe4e6; color: #e11d48;' : '' }}
                                {{ !$isToday && !$isPeriod && $isFertile ? 'background: #ecfccb; border: 2px solid #84cc16; color: #365314;' : '' }}
                            " class="mt-1.5 flex items-center justify-center rounded-full text-sm font-extrabold {{ !$isToday && !$isPeriod && !$isFertile ? 'text-gray-700' : '' }}">
                                {{ $day->format('d') }}
                            </span>
                        </button>
                    @endfor
                </div>

                <!-- Keterangan Kecil di Bawah Tanggal (Muncul Otomatis Saat Tanggal Diklik) -->
                <div style="background: #fff1f2; border: 1.5px dashed #fda4af;" class="mt-4 py-2.5 px-4 rounded-2xl text-center">
                    <p id="week-date-info" style="color: #e11d48;" class="text-xs font-bold">
                        {{ $today->translatedFormat('d M Y') }} — Hari Ini • Ketuk tanggal lain untuk melihat detailnya 
                    </p>
                </div>
            </div>


            <!-- Kartu Maskot Mood Interaktif (Dengan Animasi Suasana Cuaca Transparan) -->
            <div id="buddy-card" style="position: relative; overflow: hidden; background: linear-gradient(180deg, #ffe4e6 0%, #fff1f2 65%, #ffffff 100%); border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm text-center transition-all duration-700">
                
                        <!-- Lapisan Animasi Awan, Cuaca & Lembah Pijakan Transparan -->
                <div id="mood-weather-bg" style="position: absolute; inset: 0; pointer-events: none; z-index: 0; overflow: hidden;">
                    <svg viewBox="0 0 800 280" preserveAspectRatio="xMidYMax slice" style="width: 100%; height: 100%; opacity: 0.72;">
                        <!-- Awan Berarak -->
                        <g fill="#ffffff" style="animation: cloudDrift 4.5s infinite ease-in-out;">
                            <circle cx="80" cy="55" r="22"/><circle cx="108" cy="48" r="28"/><circle cx="138" cy="57" r="20"/>
                            <rect x="76" y="55" width="66" height="22" rx="11"/>
                        </g>
                        <g fill="#ffffff" style="animation: cloudDrift 5.2s infinite ease-in-out 0.8s;">
                            <circle cx="640" cy="60" r="24"/><circle cx="670" cy="52" r="30"/><circle cx="702" cy="62" r="22"/>
                            <rect x="635" y="60" width="72" height="24" rx="12"/>
                        </g>
                        <!-- Kilauan Cahaya Happy -->
                        <circle cx="240" cy="130" r="6" fill="#fb7185" style="animation: weatherFloat 3.4s infinite;"/>
                        <circle cx="550" cy="125" r="7" fill="#f472b6" style="animation: weatherFloat 4s infinite 0.7s;"/>
                        <path d="M210 65 L210 81 M202 73 L218 73" stroke="#fb7185" stroke-width="2.5" stroke-linecap="round" style="animation: weatherTwinkle 2.4s infinite;"/>
                        <path d="M580 75 L580 91 M572 83 L588 83" stroke="#fb7185" stroke-width="2.5" stroke-linecap="round" style="animation: weatherTwinkle 2.8s infinite 0.5s;"/>
                        <!-- Lembah Pijakan Siku (Warna Hijau Masa Subur) -->
                        <path fill="#ecfccb" fill-opacity="0.85" d="M0,210 C220,175 580,175 800,210 L800,280 L0,280 Z"/>
                        <path fill="#84cc16" fill-opacity="0.45" d="M0,235 C260,200 540,200 800,235 L800,280 L0,280 Z"/>

                    </svg>
                </div>


                <!-- Konten Utama Kartu (Di Depan Animasi) -->
                <div style="position: relative; z-index: 10;">
                    <h2 style="color: #9f1239;" class="text-sm md:text-base font-extrabold mb-3">
                        Hai {{ Auth::user()->name }}, gimana perasaanmu hari ini? 
                    </h2>

                    <div class="inline-block bg-white/95 px-5 py-2 rounded-2xl shadow-sm border border-rose-100 mb-3">
                        <p id="buddy-speech" class="text-xs md:text-sm font-bold text-gray-700">
                            Klik salah satu mood di bawah ya! 
                        </p>
                    </div>

                    <!-- Karakter Doodle Siku Joget -->
                    <div class="flex justify-center my-2">
                        <svg id="buddy-svg" style="width: 120px; height: 120px;" class="animate-dance transition-transform duration-300" viewBox="0 0 130 130" fill="none" xmlns="http://w3.org">
                            <ellipse cx="65" cy="116" rx="26" ry="5" fill="#1f2937" fill-opacity="0.12"/>
                            <path class="arm-left" d="M28 68 C16 62, 12 50, 20 46" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path class="arm-right" d="M102 68 C114 62, 118 50, 110 46" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M52 102 L50 113 M44 113 L53 113" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M78 102 L80 113 M77 113 L86 113" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path id="buddy-body" d="M65 26 C84 26, 98 37, 100 54 C107 62, 106 78, 97 87 C92 98, 78 104, 65 104 C52 104, 38 98, 33 87 C24 78, 23 62, 30 54 C32 37, 46 26, 65 26 Z" fill="#ffbcc6" stroke="#1f2937" stroke-width="3.5" stroke-linejoin="round"/>
                            <path d="M60 25 C52 16, 46 24, 57 27 C49 32, 54 38, 61 29" fill="#dcff2e" stroke="#1f2937" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M64 25 C72 16, 78 24, 67 27 C75 32, 70 38, 63 29" fill="#dcff2e" stroke="#1f2937" stroke-width="2.5" stroke-linejoin="round"/>
                            <circle cx="62" cy="27" r="3" fill="#fb7185" stroke="#1f2937" stroke-width="2"/>
                            <circle cx="51" cy="62" r="4.5" fill="#1f2937"/>
                            <circle cx="79" cy="62" r="4.5" fill="#1f2937"/>
                            <circle cx="52.5" cy="60.5" r="1.5" fill="#ffffff"/>
                            <circle cx="80.5" cy="60.5" r="1.5" fill="#ffffff"/>
                            <path d="M38 71 L41 67 M42 72 L45 68 M46 72 L49 68" stroke="#fb7185" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M82 72 L85 68 M86 72 L89 68 M90 71 L93 67" stroke="#fb7185" stroke-width="2.2" stroke-linecap="round"/>
                            <path id="buddy-mouth" d="M58 72 Q62 77 65 72 Q68 77 72 72" stroke="#1f2937" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <path d="M18 32 L18 40 M14 36 L22 36" stroke="#fb7185" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M112 28 L112 34 M109 31 L115 31" stroke="#fb7185" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <!-- Tombol Pilih Mood -->
                    <div class="flex flex-wrap justify-center gap-2 mt-4">
                        <button type="button" onclick="setMood('happy')" class="bg-white/95 hover:bg-rose-50 border border-rose-200 text-xs font-bold text-gray-700 px-3.5 py-2 rounded-full shadow-sm transition">😊 Senang & Fit</button>
                        <button type="button" onclick="setMood('cramps')" class="bg-white/95 hover:bg-rose-50 border border-rose-200 text-xs font-bold text-gray-700 px-3.5 py-2 rounded-full shadow-sm transition">😣 Lagi Kram</button>
                        <button type="button" onclick="setMood('moody')" class="bg-white/95 hover:bg-rose-50 border border-rose-200 text-xs font-bold text-gray-700 px-3.5 py-2 rounded-full shadow-sm transition">🥺 Moody</button>
                        <button type="button" onclick="setMood('tired')" class="bg-white/95 hover:bg-rose-50 border border-rose-200 text-xs font-bold text-gray-700 px-3.5 py-2 rounded-full shadow-sm transition">😴 Lemas</button>
                    </div>
                </div>

            </div>

                        <!-- Grid Tengah: Lingkaran Siklus + Kalender Bulanan (Masa Subur Hijau Muda) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Kartu Lingkaran Progres Siklus (Dinamis Mengikuti Hari Siklus) -->
                @php
                    $progressPercent = 0;
                    $ringColor = '#fda4af'; // Default fase normal (pink lembut)
                    $phaseLabel = 'Fase Normal';

                    if ($nextPeriod) {
                        // Hitung hari ke berapa dalam siklus 28 hari (hari ke-1 s/d ke-28)
                        $currentCycleDay = max(1, min(28, 28 - $daysRemaining));
                        $progressPercent = round(($currentCycleDay / 28) * 100);

                        // Tentukan warna & label berdasarkan hari siklus saat ini
                        if ($currentCycleDay <= 5) {
                            $ringColor = '#fb7185'; // Sedang Haid (Pink Tua)
                            $phaseLabel = 'Fase Menstruasi';
                        } elseif ($currentCycleDay >= 12 && $currentCycleDay <= 17) {
                            $ringColor = '#84cc16'; // Masa Subur (Hijau Segar)
                            $phaseLabel = 'Masa Subur';
                        } else {
                            $ringColor = '#fb7185'; // Fase Folikuler / Luteal
                            $phaseLabel = 'Hari ke-' . $currentCycleDay . ' Siklus';
                        }
                    }
                @endphp

                <div style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm flex flex-col items-center justify-between text-center">
                    <div class="w-full flex justify-between items-center text-xs font-bold text-gray-400 mb-2">
                        <span>Status Siklus</span>
                        <span style="color: #fb7185;">● Tersinkron Cloud</span>
                    </div>

                    <!-- Lingkaran Progres Dinamis -->
                    <div class="relative w-56 h-56 rounded-full p-3.5 flex items-center justify-center shadow-inner my-2"
                        style="background: conic-gradient({{ $ringColor }} 0% {{ $progressPercent }}%, #fff1f2 {{ $progressPercent }}% 100%);">
                        <div class="w-full h-full bg-white rounded-full flex flex-col items-center justify-center px-4 shadow-sm">
                            @if($nextPeriod)
                                <span style="color: {{ $ringColor }};" class="text-[11px] font-extrabold uppercase tracking-wider">{{ $phaseLabel }}</span>
                                <span class="text-xs font-semibold text-gray-400 mt-0.5">Haid Berikutnya</span>
                                <span class="text-3xl font-extrabold text-gray-800 mt-0.5">
                                    @if($daysRemaining > 0)
                                        {{ $daysRemaining }} Hari
                                    @elseif($daysRemaining == 0)
                                        Hari Ini
                                    @else
                                        Telat {{ abs($daysRemaining) }}h
                                    @endif
                                </span>
                                <span style="color: #fb7185;" class="text-xs font-bold mt-1">{{ $nextPeriod->format('d M Y') }}</span>
                            @else
                                <span class="text-xs font-semibold text-gray-400">Belum Ada Data</span>
                                <span class="text-lg font-extrabold text-gray-700 mt-1">Mulai Catat</span>
                            @endif

                            <div class="flex items-center gap-3 mt-2.5 text-[11px] font-bold text-gray-500">
                                <span class="flex items-center gap-1"><span style="width: 8px; height: 8px; background: #fb7185;" class="rounded-full inline-block"></span> Haid</span>
                                <span class="flex items-center gap-1"><span style="width: 8px; height: 8px; background: #84cc16;" class="rounded-full inline-block"></span> Subur</span>
                            </div>
                        </div>
                    </div>

                    <a href="#form-catat" style="background: #fb7185; box-shadow: 0 4px 12px rgba(251, 113, 133, 0.35);" class="mt-3 w-full text-white font-extrabold py-3 rounded-2xl hover:opacity-95 transition text-sm">
                        + Catat / Edit Siklus
                    </a>
                </div>

                <!-- Kartu Kalender Interaktif (Bisa Pilih Bulan & Tahun) -->
                <div style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <!-- Header Kalender: Dropdown Bulan, Tahun & Tombol Geser -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="changeCalMonth(-1)" style="width: 30px; height: 30px; background: #ffe4e6; color: #e11d48;" class="rounded-full font-extrabold text-sm flex items-center justify-center hover:opacity-80 transition">‹</button>
                                
                                <select id="cal-month-select" onchange="renderFullCalendar()" style="background: #fff1f2; border: 1.5px solid #fecdd3; color: #1f2937;" class="text-xs font-extrabold rounded-xl px-2.5 py-1.5 focus:border-rose-400 focus:ring-0">
                                    <option value="0">Januari</option>
                                    <option value="1">Februari</option>
                                    <option value="2">Maret</option>
                                    <option value="3">April</option>
                                    <option value="4">Mei</option>
                                    <option value="5">Juni</option>
                                    <option value="6">Juli</option>
                                    <option value="7">Agustus</option>
                                    <option value="8">September</option>
                                    <option value="9">Oktober</option>
                                    <option value="10">November</option>
                                    <option value="11">Desember</option>
                                </select>

                                <select id="cal-year-select" onchange="renderFullCalendar()" style="background: #fff1f2; border: 1.5px solid #fecdd3; color: #1f2937;" class="text-xs font-extrabold rounded-xl px-2.5 py-1.5 focus:border-rose-400 focus:ring-0">
                                    @for ($yr = 2020; $yr <= 2035; $yr++)
                                        <option value="{{ $yr }}" {{ $yr == $today->year ? 'selected' : '' }}>{{ $yr }}</option>
                                    @endfor
                                </select>

                                <button type="button" onclick="changeCalMonth(1)" style="width: 30px; height: 30px; background: #ffe4e6; color: #e11d48;" class="rounded-full font-extrabold text-sm flex items-center justify-center hover:opacity-80 transition">›</button>
                            </div>

                            <button type="button" onclick="resetCalToday()" style="background: #fb7185; color: #ffffff;" class="text-[11px] font-extrabold px-3 py-1.5 rounded-full shadow-sm hover:opacity-90 transition">
                                Hari Ini
                            </button>
                        </div>

                        <!-- Nama Hari -->
                        <div class="grid grid-cols-7 gap-1.5 text-center mb-2">
                            @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $dayName)
                                <div class="text-[11px] font-bold uppercase text-gray-400">{{ $dayName }}</div>
                            @endforeach
                        </div>

                        <!-- Grid Tanggal Dinamis (Dirender oleh JavaScript) -->
                        <div id="full-calendar-grid" class="grid grid-cols-7 gap-1.5 text-center min-h-[225px]">
                        </div>
                    </div>

                    <div>
                        <!-- Keterangan Tanggal yang Diklik -->
                        <div style="background: #fff1f2; border: 1px dashed #fda4af;" class="mt-3 py-2 px-3 rounded-xl text-center">
                            <p id="cal-selected-info" style="color: #e11d48;" class="text-[11px] font-bold">
                                Ketuk tanggal mana saja untuk melihat statusnya
                            </p>
                        </div>

                         <div class="flex items-center justify-center gap-4 pt-3 mt-3 border-t border-rose-100 text-[11px] font-bold text-gray-500">
                            <span class="flex items-center gap-1.5"><span style="width: 10px; height: 10px; background: #fb7185;" class="rounded-full inline-block"></span> Hari Ini</span>
                            <span class="flex items-center gap-1.5"><span style="width: 10px; height: 10px; background: #ffe4e6; border: 1px solid #fb7185;" class="rounded-full inline-block"></span> Hari Haid</span>
                            <span class="flex items-center gap-1.5"><span style="width: 10px; height: 10px; background: #ecfccb; border: 1.5px solid #84cc16;" class="rounded-full inline-block"></span> Masa Subur</span>
                        </div>
                    </div>
                </div>
            </div>

                            @php
                $sortedLogs = $logs->sortBy('start_date')->values();
                $allCyclesByYear = [];
                $availableCycleYears = [now()->year];

                foreach ($sortedLogs as $idx => $currentLog) {
                    $currDate = \Carbon\Carbon::parse($currentLog->start_date);
                    $yr = $currDate->year;
                    $mo = $currDate->month;

                    if ($idx === 0) {
                        // Catatan paling awal: hitung jarak ke catatan berikutnya (jika ada), atau standar 28 hari
                        $days = isset($sortedLogs[1])
                            ? $currDate->diffInDays(\Carbon\Carbon::parse($sortedLogs[1]->start_date))
                            : 28;
                    } else {
                        // Catatan bulan-bulan berikutnya: hitung jarak dari haid sebelumnya
                        $prevDate = \Carbon\Carbon::parse($sortedLogs[$idx - 1]->start_date);
                        $days = $prevDate->diffInDays($currDate);
                    }

                    if ($days > 0) {
                        $allCyclesByYear[$yr][$mo] = $days;
                        if (!in_array($yr, $availableCycleYears)) {
                            $availableCycleYears[] = $yr;
                        }
                    }
                }
                rsort($availableCycleYears);
            @endphp


            <!-- Kartu Lebar Penuh: Keteraturan Siklus (12 Bulan Penuh Per Tahun) -->
            <div style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                        <div>
                            <h3 class="text-base font-extrabold text-gray-800">Keteraturan Siklus Tahunan</h3>
                            <p class="text-[11px] text-gray-400">Pantau stabilitas siklus per bulan (Normal medis: 21–35 hari)</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <select id="cycle-year-filter" onchange="renderYearlyCycleChart()" style="background: #fff1f2; border: 1.5px solid #fecdd3; color: #1f2937;" class="text-xs font-extrabold rounded-xl px-2.5 py-1 focus:border-rose-400 focus:ring-0">
                                @foreach($availableCycleYears as $yrOption)
                                    <option value="{{ $yrOption }}">{{ $yrOption }}</option>
                                @endforeach
                            </select>

                            <span id="cycle-status-badge" style="display: inline-flex; align-items: center; height: fit-content; white-space: nowrap; background: #fff1f2; color: #fb7185; border: 1px solid #fecdd3;" class="text-[11px] font-extrabold px-3 py-1 rounded-full shrink-0">
                                ● Memuat...
                            </span>
                        </div>
                    </div>

                    <div style="height: 185px;" class="flex items-center justify-center">
                        <svg id="yearly-cycle-svg" viewBox="0 0 660 175" style="width: 100%; height: 100%;"></svg>
                    </div>
                </div>

                <div style="background: #fff1f2; border: 1.5px dashed #fda4af;" class="mt-3 p-3 rounded-2xl flex items-center justify-between text-xs">
                    <div>
                        <span class="text-gray-500 font-semibold">Rata-rata Tahun Ini:</span>
                        <strong id="cycle-avg-text" style="color: #e11d48;" class="ml-1 font-extrabold">28 Hari</strong>
                    </div>
                    <span id="cycle-note-text" class="text-[11px] font-bold text-gray-600">
                        Standar medis 28 hari
                    </span>
                </div>
            </div>

                            <!-- Kartu Lebar Penuh: Rekap Mood Mingguan -->
            <div style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-extrabold text-gray-800">Rekap Mood Mingguan</h3>
                            <p class="text-[11px] text-gray-400">Otomatis tercatat saat kamu klik mood Siku</p>
                        </div>
                        <span style="background: #ffe4e6; color: #e11d48;" class="text-[11px] font-extrabold px-3 py-1 rounded-full">
                            7 Hari Terakhir
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-4 my-2">
                        <div class="grid grid-cols-2 gap-x-6 gap-y-2.5 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span style="width: 4px; height: 26px; background: #fb7185;" class="rounded-full inline-block"></span>
                                <div>
                                    <p id="stat-happy-text" class="font-extrabold text-gray-800">0 Hari</p>
                                    <p class="text-[11px] text-gray-400">Happy & Fit</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span style="width: 4px; height: 26px; background: #f97316;" class="rounded-full inline-block"></span>
                                <div>
                                    <p id="stat-cramps-text" class="font-extrabold text-gray-800">0 Hari</p>
                                    <p class="text-[11px] text-gray-400">Lagi Kram</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span style="width: 4px; height: 26px; background: #eab308;" class="rounded-full inline-block"></span>
                                <div>
                                    <p id="stat-moody-text" class="font-extrabold text-gray-800">0 Hari</p>
                                    <p class="text-[11px] text-gray-400">Moody</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span style="width: 4px; height: 26px; background: #3b82f6;" class="rounded-full inline-block"></span>
                                <div>
                                    <p id="stat-tired-text" class="font-extrabold text-gray-800">0 Hari</p>
                                    <p class="text-[11px] text-gray-400">Lemas</p>
                                </div>
                            </div>
                        </div>

                        <div style="width: 120px; height: 120px;" class="shrink-0">
                            <div id="mood-donut-ring" style="width: 100%; height: 100%; border-radius: 9999px; background: #f3f4f6; padding: 18px;" class="flex items-center justify-center shadow-inner">
                                <div class="w-full h-full bg-white rounded-full flex flex-col items-center justify-center text-center shadow-sm">
                                    <span class="text-[10px] font-bold text-gray-400">Dominan</span>
                                    <span id="mood-dominant-label" class="text-xs font-extrabold text-gray-400">Belum Ada</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="weekly-mood-faces" class="grid grid-cols-7 gap-1.5 text-center pt-4 mt-3 border-t border-rose-100"></div>
            </div>

            <!-- Kotak Lebar Penuh 1: Form Catat Siklus & Gejala -->
            <div id="form-catat" style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm">
                <h3 class="text-base font-extrabold text-gray-800 mb-4">Catat Siklus & Gejala Harian</h3>
                <form action="{{ route('period-logs.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Tanggal Mulai Haid *</label>
                            <input type="date" name="start_date" required class="w-full rounded-xl border-rose-200 text-sm focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Tanggal Selesai (Opsional)</label>
                            <input type="date" name="end_date" class="w-full rounded-xl border-rose-200 text-sm focus:border-rose-500 focus:ring-rose-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1.5">Pilih Cepat atau Ketik Gejala</label>
                        <div class="flex flex-wrap gap-2 mb-2">
                            @foreach(['Kram perut', 'Mood swing', 'Pusing', 'Lemas', 'Nyeri punggung', 'Normal'] as $sym)
                                <button type="button" onclick="addSymptom('{{ $sym }}')" style="background: #ffe4e6; color: #e11d48;" class="text-xs font-bold px-3 py-1.5 rounded-full hover:opacity-80 transition">
                                    + {{ $sym }}
                                </button>
                            @endforeach
                        </div>
                        <input type="text" id="symptoms-input" name="symptoms" placeholder="Gejala yang dirasakan..." class="w-full rounded-xl border-rose-200 text-sm focus:border-rose-500 focus:ring-rose-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Catatan Pribadi</label>
                        <input type="text" name="notes" placeholder="Contoh: Banyak minum air putih & kompres hangat" class="w-full rounded-xl border-rose-200 text-sm focus:border-rose-500 focus:ring-rose-500">
                    </div>

                    <button type="submit" style="background: #fb7185; box-shadow: 0 4px 12px rgba(251, 113, 133, 0.35);" class="w-full md:w-auto text-white font-extrabold text-sm px-6 py-3 rounded-xl hover:opacity-95 transition">
                        Simpan Catatan ke Cloud
                    </button>
                </form>
            </div>

            <!-- Kotak Lebar Penuh 2: Riwayat Siklus -->
            <div style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-extrabold text-gray-800">Riwayat Siklus</h3>
                    <span style="background: #fb7185; color: #ffffff;" class="text-xs font-extrabold px-3 py-1 rounded-full">
                        {{ $logs->count() }} Catatan
                    </span>
                </div>

                @if($logs->count() > 0)
                    <div class="space-y-3">
                        @foreach($logs as $log)
                            <div style="background: #fff1f2; border: 1.5px solid #fecdd3; margin-bottom: 10px;" class="flex items-center justify-between p-4 rounded-2xl">
                                <div>
                                    <p class="text-sm font-extrabold text-gray-800">
                                        {{ $log->start_date->format('d M Y') }} 
                                        <span class="text-gray-400 font-medium text-xs">→ {{ $log->end_date ? $log->end_date->format('d M Y') : 'Berlangsung' }}</span>
                                    </p>
                                    <p style="color: #e11d48;" class="text-xs font-bold mt-1">{{ $log->symptoms ?? 'Tanpa gejala' }}</p>
                                    @if($log->notes)
                                        <p class="text-xs text-gray-500 mt-0.5 italic">"{{ $log->notes }}"</p>
                                    @endif
                                </div>
                                 <form id="delete-form-{{ $log->id }}" action="{{ route('period-logs.destroy', $log->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="openDeleteModal('delete-form-{{ $log->id }}')" style="border: 1.5px solid #fb7185; color: #fb7185;" class="text-xs bg-white hover:bg-rose-50 font-extrabold px-3.5 py-1.5 rounded-xl transition">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="background: #fff1f2; border: 1.5px dashed #fda4af;" class="text-center py-6 px-4 rounded-2xl">
                        <p class="text-xs font-bold text-gray-500">Belum ada riwayat tersimpan.</p>
                    </div>
                @endif
            </div>

                        <!-- Kotak Lebar Penuh 3: Wawasan Harian & Kesuburan -->
            <div style="background: #ffffff; border: 2px solid #fb7185;" class="rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-gray-800">Wawasan Harian & Kesuburan</h3>
                        <p class="text-xs text-gray-400">Geser ke samping atau klik kartu untuk membaca info lengkap</p>
                    </div>
                    <div class="flex gap-2">
                        <button id="btn-prev" type="button" onclick="scrollCards(-260, this)" style="width: 36px; height: 36px; background: #ffe4e6; color: #fb7185;" class="rounded-full font-extrabold text-base flex items-center justify-center transition">‹</button>
                        <button id="btn-next" type="button" onclick="scrollCards(260, this)" style="width: 36px; height: 36px; background: #ffe4e6; color: #fb7185;" class="rounded-full font-extrabold text-base flex items-center justify-center transition">›</button>
                    </div>
                </div>

                <div id="insight-carousel" class="flex gap-4 overflow-x-auto pb-2 scroll-smooth" style="scrollbar-width: none;">

                    @if(isset($tips) && $tips->count() > 0)
                        @foreach($tips as $tip)
                            <div onclick="openInsight('{{ addslashes($tip->title) }}', '{{ addslashes($tip->content) }}', 'Tips dari Admin SiklusKu')" style="min-width: 245px; max-width: 245px; padding: 22px; background: linear-gradient(135deg, #fb7185, #fda4af);" class="text-white rounded-3xl shadow-sm cursor-pointer flex flex-col justify-between hover:opacity-95 transition">
                                <div>
                                    <span style="background: rgba(255,255,255,0.28); padding: 4px 10px;" class="text-[10px] font-bold rounded-full uppercase inline-flex items-center gap-1.5">
                                        <img src="{{ asset('logosiklus.png') }}" alt="Logo" style="width: 14px; height: 14px; object-fit: contain; border-radius: 9999px;">
                                        <span>Update Cloud</span>
                                    </span>
                                    <h4 class="font-extrabold text-base mt-3 leading-snug text-white">{{ $tip->title }}</h4>
                                </div>
                                <p class="text-xs text-rose-50 mt-5 font-semibold">Baca selengkapnya →</p>
                            </div>
                        @endforeach
                    @endif

                    <!-- Kartu 1: Kesuburan -->
                    <div onclick="openInsight('Memahami Masa Subur & Ovulasi', 'Masa subur terjadi di sekitar hari ke-12 hingga ke-16 sebelum jadwal haid berikutnya. Pada fase ini, sel telur dilepaskan dari ovarium (ovulasi) dan peluang kehamilan berada di titik tertinggi.', 'Kesuburan')" style="min-width: 245px; max-width: 245px; padding: 22px; background: linear-gradient(135deg, #fb7185, #fda4af);" class="text-white rounded-3xl shadow-sm cursor-pointer flex flex-col justify-between hover:opacity-95 transition">
                        <div>
                            <span style="background: rgba(255,255,255,0.28); padding: 4px 10px;" class="text-[10px] font-bold rounded-full uppercase inline-flex items-center gap-1.5">
                                <img src="{{ asset('logosiklus.png') }}" alt="Logo" style="width: 14px; height: 14px; object-fit: contain; border-radius: 9999px;">
                                <span>Kesuburan</span>
                            </span>
                            <h4 class="font-extrabold text-base mt-3 leading-snug text-white">Tanda Tubuh Sedang dalam Masa Subur</h4>
                        </div>
                        <p class="text-xs text-rose-50 mt-5 font-semibold">Ketuk untuk membaca →</p>
                    </div>

                    <!-- Kartu 2: Perawatan Haid -->
                    <div onclick="openInsight('Cara Alami Meredakan Kram Perut', 'Kram saat haid dipicu kontraksi otot rahim. Kompres hangat di perut bagian bawah dan minum teh hangat tanpa kafein bisa membantu melancarkan aliran darah dan meredakan nyeri.', 'Perawatan Haid')" style="min-width: 245px; max-width: 245px; padding: 22px; background: linear-gradient(135deg, #fb7185, #fda4af);" class="text-white rounded-3xl shadow-sm cursor-pointer flex flex-col justify-between hover:opacity-95 transition">
                        <div>
                            <span style="background: rgba(255,255,255,0.28); padding: 4px 10px;" class="text-[10px] font-bold rounded-full uppercase inline-flex items-center gap-1.5">
                                <img src="{{ asset('logosiklus.png') }}" alt="Logo" style="width: 14px; height: 14px; object-fit: contain; border-radius: 9999px;">
                                <span>Perawatan</span>
                            </span>
                            <h4 class="font-extrabold text-base mt-3 leading-snug text-white">4 Cara Ampuh Redakan Kram Hari Pertama</h4>
                        </div>
                        <p class="text-xs text-rose-50 mt-5 font-semibold">Ketuk untuk membaca →</p>
                    </div>

                    <!-- Kartu 3: Hormon & Mood -->
                    <div onclick="openInsight('Mengelola Mood Swing Sebelum Haid', 'Fluktuasi hormon estrogen dan progesteron menjelang menstruasi dapat memengaruhi serotonin di otak. Tidur cukup, kurangi gula berlebih, dan jalan santai membantu menstabilkan suasana hati.', 'Hormon & Mood')" style="min-width: 245px; max-width: 245px; padding: 22px; background: linear-gradient(135deg, #fb7185, #fda4af);" class="text-white rounded-3xl shadow-sm cursor-pointer flex flex-col justify-between hover:opacity-95 transition">
                        <div>
                            <span style="background: rgba(255,255,255,0.28); padding: 4px 10px;" class="text-[10px] font-bold rounded-full uppercase inline-flex items-center gap-1.5">
                                <img src="{{ asset('logosiklus.png') }}" alt="Logo" style="width: 14px; height: 14px; object-fit: contain; border-radius: 9999px;">
                                <span>Hormon & Mood</span>
                            </span>
                            <h4 class="font-extrabold text-base mt-3 leading-snug text-white">Kenapa Mood Mudah Berubah Jelang Haid?</h4>
                        </div>
                        <p class="text-xs text-rose-50 mt-5 font-semibold">Ketuk untuk membaca →</p>
                    </div>

                    <!-- Kartu 4: Nutrisi -->
                    <div onclick="openInsight('Nutrisi Penting Saat Menstruasi', 'Perbanyak konsumsi makanan kaya zat besi seperti bayam, kacang-kacangan, dan ikan untuk mengganti zat besi yang hilang selama haid serta mencegah tubuh mudah lemas.', 'Nutrisi')" style="min-width: 245px; max-width: 245px; padding: 22px; background: linear-gradient(135deg, #fb7185, #fda4af);" class="text-white rounded-3xl shadow-sm cursor-pointer flex flex-col justify-between hover:opacity-95 transition">
                        <div>
                            <span style="background: rgba(255,255,255,0.28); padding: 4px 10px;" class="text-[10px] font-bold rounded-full uppercase inline-flex items-center gap-1.5">
                                <img src="{{ asset('logosiklus.png') }}" alt="Logo" style="width: 14px; height: 14px; object-fit: contain; border-radius: 9999px;">
                                <span>Nutrisi</span>
                            </span>
                            <h4 class="font-extrabold text-base mt-3 leading-snug text-white">Makanan Penambah Energi Saat Sedang Haid</h4>
                        </div>
                        <p class="text-xs text-rose-50 mt-5 font-semibold">Ketuk untuk membaca →</p>
                    </div>
                </div>

                    <!-- Pop-up Modal Detail Artikel -->
    <div id="insight-modal" onclick="closeInsight()" style="background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); padding: 20px;" class="fixed inset-0 hidden items-center justify-center z-50">
        <div onclick="event.stopPropagation()" style="max-width: 460px; width: 100%; position: relative; overflow: hidden; background: #ffffff; border: 2px solid #fb7185; border-radius: 28px; padding: 28px;" class="shadow-2xl mx-auto">
            <div style="position: absolute; inset: 0; opacity: 0.5; pointer-events: none; z-index: 0; background: linear-gradient(180deg, #f9dec9 0%, #fdebd8 55%, #e8f5d6 100%);">
                <svg viewBox="0 0 460 380" preserveAspectRatio="xMidYMax slice" style="width: 100%; height: 100%;">
                    <path fill="#a3b18a" fill-opacity="0.65" d="M0,265 C120,235 230,280 340,250 C400,235 435,245 460,255 L460,380 L0,380 Z"/>
                    <path fill="#84a955" d="M0,295 C140,265 260,310 390,280 C430,270 445,278 460,285 L460,380 L0,380 Z"/>
                    <path fill="#a7c957" d="M0,325 C160,305 300,340 460,315 L460,380 L0,380 Z"/>
                </svg>
            </div>

            <div style="position: relative; z-index: 10;">
                <div class="flex items-center justify-between">
                    <span id="modal-tag" style="background: rgba(255,255,255,0.9); color: #e11d48; border: 1.5px solid #fb7185; padding: 5px 14px;" class="text-xs font-extrabold rounded-full uppercase">Wawasan</span>
                    <button type="button" onclick="closeInsight()" style="width: 30px; height: 30px; background: rgba(255,255,255,0.9); color: #6b7280;" class="rounded-full text-sm font-bold flex items-center justify-center hover:text-gray-900">✕</button>
                </div>
                <div id="modal-doodle" class="flex justify-center my-4"></div>
                <h3 id="modal-title" class="text-xl font-extrabold text-gray-900 text-center leading-snug">Judul Artikel</h3>
                <div style="background: rgba(255, 255, 255, 0.92); border: 1px solid #fecdd3; border-radius: 18px; padding: 16px;" class="mt-4">
                    <p id="modal-content" class="text-sm text-gray-700 leading-relaxed text-center">Isi penjelasan kesehatan...</p>
                </div>
                <button type="button" onclick="closeInsight()" style="background: #fb7185; box-shadow: 0 4px 12px rgba(251, 113, 133, 0.35); border-radius: 16px; padding: 13px;" class="mt-5 w-full text-white font-extrabold text-sm hover:opacity-95 transition">Mengerti, Terima Kasih.</button>
            </div>
        </div>
    </div>

        <!-- Pop-up Modal Konfirmasi Hapus (Gaya SiklusKu) -->
    <div id="delete-confirm-modal" onclick="closeDeleteModal()" style="background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); padding: 20px;" class="fixed inset-0 hidden items-center justify-center z-50">
        <div onclick="event.stopPropagation()" style="max-width: 380px; width: 100%; background: #ffffff; border: 2px solid #fb7185; border-radius: 28px; padding: 26px;" class="shadow-2xl mx-auto text-center">
            <div style="width: 56px; height: 56px; background: #ffe4e6; color: #e11d48;" class="rounded-full flex items-center justify-center mx-auto mb-4">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
            </div>
            <h3 class="text-lg font-extrabold text-gray-900">Hapus Catatan Siklus?</h3>
            <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                Catatan tanggal haid dan gejala ini akan dihapus permanen dari cloud. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="grid grid-cols-2 gap-3 mt-6">
                <button type="button" onclick="closeDeleteModal()" style="background: #fff1f2; color: #e11d48; border: 1.5px solid #fecdd3;" class="py-2.5 rounded-2xl text-xs font-extrabold hover:bg-rose-100 transition">
                    Batal
                </button>
                <button type="button" onclick="confirmDeleteSubmit()" style="background: #fb7185; box-shadow: 0 4px 12px rgba(251, 113, 133, 0.35);" class="py-2.5 rounded-2xl text-xs font-extrabold text-white hover:opacity-95 transition">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>


        <script>
        function addSymptom(text) {
            const input = document.getElementById('symptoms-input');
            if (input) input.value = input.value ? input.value + ', ' + text : text;
        }

        function showWeekDateInfo(infoText, btnElement) {
            const infoBox = document.getElementById('week-date-info');
            if (infoBox) infoBox.innerText = infoText;
            document.querySelectorAll('.week-day-btn').forEach(el => { el.style.backgroundColor = 'transparent'; });
            if (btnElement) btnElement.style.backgroundColor = '#fff1f2';
        }

        function scrollCards(offset, activeBtn) {
            const carousel = document.getElementById('insight-carousel');
            if (carousel) carousel.scrollBy({ left: offset, behavior: 'smooth' });
            ['btn-prev', 'btn-next'].forEach(id => {
                const b = document.getElementById(id);
                if (b) { b.style.background = '#ffe4e6'; b.style.color = '#fb7185'; }
            });
            if (activeBtn) { activeBtn.style.background = '#fb7185'; activeBtn.style.color = '#ffffff'; }
        }

        function openInsight(title, content, tag) {
            document.getElementById('modal-title').innerText = title;
            document.getElementById('modal-content').innerText = content;
            document.getElementById('modal-tag').innerText = tag;
            document.getElementById('modal-doodle').innerHTML = `<svg width="85" height="85" viewBox="0 0 100 100" fill="none"><polygon points="50,18 59,38 80,41 64,56 68,77 50,67 32,77 36,56 20,41 41,38" fill="#dcff2e" stroke="#1f2937" stroke-width="2.8" stroke-linejoin="round"/><circle cx="45" cy="48" r="2" fill="#1f2937"/><circle cx="55" cy="48" r="2" fill="#1f2937"/><path d="M47 53 Q50 56 53 53" stroke="#1f2937" stroke-width="2" stroke-linecap="round"/></svg>`;
            const modal = document.getElementById('insight-modal');
            if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
        }

        function closeInsight() {
            const modal = document.getElementById('insight-modal');
            if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
        }
                let formToDeleteId = null;

        function openDeleteModal(formId) {
            formToDeleteId = formId;
            const modal = document.getElementById('delete-confirm-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeDeleteModal() {
            formToDeleteId = null;
            const modal = document.getElementById('delete-confirm-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function confirmDeleteSubmit() {
            if (formToDeleteId) {
                const form = document.getElementById(formToDeleteId);
                if (form) form.submit();
            }
        }

                const weekDaysShort = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                let weeklyMoods = {!! json_encode($weeklyMoodsFromDb ?? [null, null, null, null, null, null, null]) !!};
                const initialTodayMood = {!! json_encode($todayMoodFromDb ?? null) !!};


        // Warna ikon wajah disamakan persis dengan warna mood Siku
        const moodFaceConfig = {
            happy:  { bg: '#ffe4e6', border: '#fb7185', svg: '<circle cx="11" cy="12" r="1.5" fill="#1f2937"/><circle cx="19" cy="12" r="1.5" fill="#1f2937"/><path d="M11 16 Q15 20 19 16" stroke="#1f2937" stroke-width="2" stroke-linecap="round" fill="none"/>' },
            cramps: { bg: '#fed7aa', border: '#f97316', svg: '<path d="M9 11 L13 13 M13 11 L9 13 M17 11 L21 13 M21 11 L17 13" stroke="#1f2937" stroke-width="1.8" stroke-linecap="round"/><path d="M11 18 Q15 15 19 18" stroke="#1f2937" stroke-width="2" stroke-linecap="round" fill="none"/>' },
            moody:  { bg: '#fef08a', border: '#eab308', svg: '<circle cx="11" cy="12" r="1.5" fill="#1f2937"/><circle cx="19" cy="12" r="1.5" fill="#1f2937"/><path d="M11 17 Q13 15 15 17 Q17 19 19 17" stroke="#1f2937" stroke-width="1.8" stroke-linecap="round" fill="none"/>' },
            tired:  { bg: '#bae6fd', border: '#3b82f6', svg: '<path d="M9 12 L13 12 M17 12 L21 12" stroke="#1f2937" stroke-width="2" stroke-linecap="round"/><circle cx="15" cy="17" r="2" fill="#1f2937"/>' },
            empty:  { bg: '#f9fafb', border: '#e5e7eb', svg: '<line x1="11" y1="14" x2="19" y2="14" stroke="#9ca3af" stroke-width="2" stroke-linecap="round"/>' }
        };

        function renderWeeklyMoodRecap() {
            const facesContainer = document.getElementById('weekly-mood-faces');
            if (!facesContainer) return;
            const todayIndex = {{ \Carbon\Carbon::now('Asia/Jakarta')->dayOfWeekIso - 1 }};
            facesContainer.innerHTML = '';

            weeklyMoods.forEach((m, idx) => {
                const cfg = m ? (moodFaceConfig[m] || moodFaceConfig.empty) : moodFaceConfig.empty;
                const isTodayCol = (idx === todayIndex);
                facesContainer.innerHTML += `<div class="flex flex-col items-center"><div style="width: 34px; height: 34px; background: ${cfg.bg}; border: 2px solid ${cfg.border}; ${isTodayCol ? 'transform: scale(1.12); box-shadow: 0 3px 8px rgba(0,0,0,0.1);' : 'opacity: 0.9;'}" class="rounded-xl flex items-center justify-center transition"><svg width="26" height="26" viewBox="0 0 30 26">${cfg.svg}</svg></div><span style="${isTodayCol ? 'color: #fb7185;' : ''}" class="text-[10px] font-extrabold mt-1.5 ${isTodayCol ? '' : 'text-gray-400'}">${weekDaysShort[idx]}</span></div>`;
            });

            const happyCount = weeklyMoods.filter(x => x === 'happy').length;
            const crampsCount = weeklyMoods.filter(x => x === 'cramps').length;
            const moodyCount = weeklyMoods.filter(x => x === 'moody').length;
            const tiredCount = weeklyMoods.filter(x => x === 'tired').length;
            const totalFilled = happyCount + crampsCount + moodyCount + tiredCount;

            document.getElementById('stat-happy-text').innerText = `${happyCount} Hari`;
            document.getElementById('stat-cramps-text').innerText = `${crampsCount} Hari`;
            document.getElementById('stat-moody-text').innerText = `${moodyCount} Hari`;
            document.getElementById('stat-tired-text').innerText = `${tiredCount} Hari`;

            const ring = document.getElementById('mood-donut-ring');
            const domLabel = document.getElementById('mood-dominant-label');

            if (totalFilled === 0) {
                if (ring) ring.style.background = '#f3f4f6';
                if (domLabel) { domLabel.innerText = 'Belum Ada'; domLabel.style.color = '#9ca3af'; }
            } else {
                const p1 = Math.round((happyCount / totalFilled) * 100);
                const p2 = p1 + Math.round((crampsCount / totalFilled) * 100);
                const p3 = p2 + Math.round((moodyCount / totalFilled) * 100);
                if (ring) ring.style.background = `conic-gradient(#fb7185 0% ${p1}%, #f97316 ${p1}% ${p2}%, #eab308 ${p2}% ${p3}%, #3b82f6 ${p3}% 100%)`;

                if (domLabel) {
                    const maxVal = Math.max(happyCount, crampsCount, moodyCount, tiredCount);
                    if (happyCount === maxVal) { domLabel.innerText = 'Happy'; domLabel.style.color = '#fb7185'; }
                    else if (crampsCount === maxVal) { domLabel.innerText = 'Kram'; domLabel.style.color = '#f97316'; }
                    else if (moodyCount === maxVal) { domLabel.innerText = 'Moody'; domLabel.style.color = '#eab308'; }
                    else { domLabel.innerText = 'Lemas'; domLabel.style.color = '#3b82f6'; }
                }
            }
        }

                function setMood(mood, saveToCloud = true) {
            const card = document.getElementById('buddy-card');
            const weatherBg = document.getElementById('mood-weather-bg');
            const body = document.getElementById('buddy-body');
            const mouth = document.getElementById('buddy-mouth');
            const speech = document.getElementById('buddy-speech');
            const svg = document.getElementById('buddy-svg');
            const greenHill = `<path fill="#ecfccb" fill-opacity="0.85" d="M0,210 C220,175 580,175 800,210 L800,280 L0,280 Z"/><path fill="#84cc16" fill-opacity="0.45" d="M0,235 C260,200 540,200 800,235 L800,280 L0,280 Z"/>`;

            if (svg) { svg.style.transform = 'scale(1.18) rotate(8deg)'; setTimeout(() => { svg.style.transform = 'scale(1) rotate(0deg)'; }, 300); }

            if (mood === 'happy') {
                if (card) card.style.background = 'linear-gradient(180deg, #ffe4e6 0%, #fff1f2 65%, #ffffff 100%)';
                if (body) body.setAttribute('fill', '#ffbcc6');
                if (mouth) mouth.setAttribute('d', 'M58 72 Q62 77 65 72 Q68 77 72 72');
                if (speech) speech.innerText = "Senang dengar kamu lagi fit hari ini! Tetap jaga hidrasi ya.";
                if (weatherBg) weatherBg.innerHTML = `<svg viewBox="0 0 800 280" preserveAspectRatio="xMidYMax slice" style="width:100%;height:100%;opacity:0.72;"><g fill="#ffffff" style="animation:cloudDrift 4.5s infinite ease-in-out;"><circle cx="80" cy="55" r="22"/><circle cx="108" cy="48" r="28"/><circle cx="138" cy="57" r="20"/><rect x="76" y="55" width="66" height="22" rx="11"/></g><g fill="#ffffff" style="animation:cloudDrift 5.2s infinite ease-in-out 0.8s;"><circle cx="640" cy="60" r="24"/><circle cx="670" cy="52" r="30"/><circle cx="702" cy="62" r="22"/><rect x="635" y="60" width="72" height="24" rx="12"/></g><circle cx="240" cy="130" r="6" fill="#fb7185" style="animation:weatherFloat 3.4s infinite;"/><circle cx="550" cy="125" r="7" fill="#f472b6" style="animation:weatherFloat 4s infinite 0.7s;"/>${greenHill}</svg>`;
            } else if (mood === 'cramps') {
                if (card) card.style.background = 'linear-gradient(180deg, #fed7aa 0%, #ffedd5 65%, #ffffff 100%)';
                if (body) body.setAttribute('fill', '#fdba74');
                if (mouth) mouth.setAttribute('d', 'M58 76 Q65 69 72 76');
                if (speech) speech.innerText = "Lagi kram perut? Kompres air hangat dan kurangi aktivitas berat dulu hari ini.";
                if (weatherBg) weatherBg.innerHTML = `<svg viewBox="0 0 800 280" preserveAspectRatio="xMidYMax slice" style="width:100%;height:100%;opacity:0.72;"><g fill="#fff7ed" style="animation:cloudDrift 4.8s infinite ease-in-out;"><circle cx="85" cy="58" r="22"/><circle cx="113" cy="50" r="28"/><circle cx="143" cy="60" r="20"/><rect x="80" y="58" width="68" height="22" rx="11"/></g><path d="M235 170 Q223 145 235 120 Q247 95 235 70" stroke="#f97316" stroke-width="3.5" fill="none" stroke-linecap="round" style="animation:weatherFloat 3.2s infinite;"/><path d="M555 170 Q543 145 555 120 Q567 95 555 70" stroke="#f97316" stroke-width="3.5" fill="none" stroke-linecap="round" style="animation:weatherFloat 3.4s infinite 0.4s;"/>${greenHill}</svg>`;
            } else if (mood === 'moody') {
                if (card) card.style.background = 'linear-gradient(180deg, #fef08a 0%, #fef9c3 65%, #ffffff 100%)';
                if (body) body.setAttribute('fill', '#fde047');
                if (mouth) mouth.setAttribute('d', 'M57 73 Q61 70 65 73 Q69 76 73 73');
                if (speech) speech.innerText = "Berharap kondisimu segera membaik!";
                if (weatherBg) weatherBg.innerHTML = `<svg viewBox="0 0 800 280" preserveAspectRatio="xMidYMax slice" style="width:100%;height:100%;opacity:0.75;"><g fill="#ffffff" style="animation:cloudDrift 4s infinite ease-in-out;"><circle cx="80" cy="58" r="24"/><circle cx="110" cy="50" r="30"/><circle cx="142" cy="60" r="22"/><rect x="75" y="58" width="72" height="24" rx="12"/></g><line x1="95" y1="95" x2="88" y2="120" stroke="#ca8a04" stroke-width="2.5" stroke-linecap="round" style="animation:weatherRain 1.7s infinite;"/><line x1="650" y1="95" x2="643" y2="120" stroke="#ca8a04" stroke-width="2.5" stroke-linecap="round" style="animation:weatherRain 1.8s infinite 0.3s;"/>${greenHill}</svg>`;
            } else if (mood === 'tired') {
                if (card) card.style.background = 'linear-gradient(180deg, #dbeafe 0%, #eff6ff 65%, #ffffff 100%)';
                if (body) body.setAttribute('fill', '#bae6fd');
                if (mouth) mouth.setAttribute('d', 'M60 73 L70 73');
                if (speech) speech.innerText = "Jangan dipaksain ya, istirahat lebih awal malam ini biar energimu pulih.";
                if (weatherBg) weatherBg.innerHTML = `<svg viewBox="0 0 800 280" preserveAspectRatio="xMidYMax slice" style="width:100%;height:100%;opacity:0.75;"><g fill="#ffffff" style="animation:cloudDrift 5.2s infinite ease-in-out;"><circle cx="85" cy="60" r="22"/><circle cx="113" cy="52" r="28"/><circle cx="143" cy="62" r="20"/><rect x="80" y="60" width="68" height="22" rx="11"/></g><text x="240" y="150" fill="#2563eb" font-size="18" font-weight="bold" style="animation:weatherFloat 3.5s infinite;">zZ</text><text x="530" y="160" fill="#2563eb" font-size="20" font-weight="bold" style="animation:weatherFloat 4s infinite 0.8s;">zZ</text>${greenHill}</svg>`;
            }

            const todayIndex = {{ \Carbon\Carbon::now('Asia/Jakarta')->dayOfWeekIso - 1 }};
            weeklyMoods[todayIndex] = mood;
            renderWeeklyMoodRecap();

            if (saveToCloud) {
                fetch("{{ route('mood-logs.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ mood: mood })
                });
            }
        }

        function renderWeeklyMoodRecap() {
            const facesContainer = document.getElementById('weekly-mood-faces');
            if (!facesContainer) return;
            const todayIndex = (new Date().getDay() + 6) % 7;
            facesContainer.innerHTML = '';

            weeklyMoods.forEach((m, idx) => {
                const cfg = m ? (moodFaceConfig[m] || moodFaceConfig.empty) : moodFaceConfig.empty;
                const isTodayCol = (idx === todayIndex);
                facesContainer.innerHTML += `<div class="flex flex-col items-center"><div style="width: 34px; height: 34px; background: ${cfg.bg}; border: 2px solid ${cfg.border}; ${isTodayCol ? 'transform: scale(1.12); box-shadow: 0 3px 8px rgba(0,0,0,0.1);' : 'opacity: 0.9;'}" class="rounded-xl flex items-center justify-center transition"><svg width="26" height="26" viewBox="0 0 30 26">${cfg.svg}</svg></div><span style="${isTodayCol ? 'color: #fb7185;' : ''}" class="text-[10px] font-extrabold mt-1.5 ${isTodayCol ? '' : 'text-gray-400'}">${weekDaysShort[idx]}</span></div>`;
            });

            const happyCount = weeklyMoods.filter(x => x === 'happy').length;
            const crampsCount = weeklyMoods.filter(x => x === 'cramps').length;
            const moodyCount = weeklyMoods.filter(x => x === 'moody').length;
            const tiredCount = weeklyMoods.filter(x => x === 'tired').length;
            const totalFilled = happyCount + crampsCount + moodyCount + tiredCount;

            document.getElementById('stat-happy-text').innerText = `${happyCount} Hari`;
            document.getElementById('stat-cramps-text').innerText = `${crampsCount} Hari`;
            document.getElementById('stat-moody-text').innerText = `${moodyCount} Hari`;
            document.getElementById('stat-tired-text').innerText = `${tiredCount} Hari`;

            const ring = document.getElementById('mood-donut-ring');
            const domLabel = document.getElementById('mood-dominant-label');

            if (totalFilled === 0) {
                if (ring) ring.style.background = '#f3f4f6';
                if (domLabel) { domLabel.innerText = 'Belum Ada'; domLabel.style.color = '#9ca3af'; }
            } else {
                const p1 = Math.round((happyCount / totalFilled) * 100);
                const p2 = p1 + Math.round((crampsCount / totalFilled) * 100);
                const p3 = p2 + Math.round((moodyCount / totalFilled) * 100);
                if (ring) ring.style.background = `conic-gradient(#fb7185 0% ${p1}%, #f97316 ${p1}% ${p2}%, #eab308 ${p2}% ${p3}%, #3b82f6 ${p3}% 100%)`;

                if (domLabel) {
                    const maxVal = Math.max(happyCount, crampsCount, moodyCount, tiredCount);
                    if (happyCount === maxVal) { domLabel.innerText = 'Happy'; domLabel.style.color = '#fb7185'; }
                    else if (crampsCount === maxVal) { domLabel.innerText = 'Kram'; domLabel.style.color = '#f97316'; }
                    else if (moodyCount === maxVal) { domLabel.innerText = 'Moody'; domLabel.style.color = '#eab308'; }
                    else { domLabel.innerText = 'Lemas'; domLabel.style.color = '#3b82f6'; }
                }
            }
        }
        const periodDatesList = {!! json_encode($periodDates ?? []) !!};
        const fertileDatesList = {!! json_encode($fertileDates ?? []) !!};

        const todayStr = "{{ $today->format('Y-m-d') }}";
        const monthNamesID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        let currentCalMonth = {{ $today->month - 1 }};
        let currentCalYear = {{ $today->year }};

                function renderFullCalendar() {
            const monthSelect = document.getElementById('cal-month-select');
            const yearSelect = document.getElementById('cal-year-select');
            const grid = document.getElementById('full-calendar-grid');
            if (!monthSelect || !yearSelect || !grid) return;

            currentCalMonth = parseInt(monthSelect.value);
            currentCalYear = parseInt(yearSelect.value);
            const firstDay = new Date(currentCalYear, currentCalMonth, 1).getDay();
            const daysInMonth = new Date(currentCalYear, currentCalMonth + 1, 0).getDate();
            grid.innerHTML = '';

            for (let i = 0; i < firstDay; i++) grid.innerHTML += `<div class="py-1"></div>`;

            for (let d = 1; d <= daysInMonth; d++) {
                const mm = String(currentCalMonth + 1).padStart(2, '0');
                const dd = String(d).padStart(2, '0');
                const fullDate = `${currentCalYear}-${mm}-${dd}`;
                const readableDate = `${d} ${monthNamesID[currentCalMonth]} ${currentCalYear}`;
                const isToday = (fullDate === todayStr);
                const isPeriod = periodDatesList.includes(fullDate);
                const isFertile = fertileDatesList.includes(fullDate);

                let styleStr = 'width: 34px; height: 34px; cursor: pointer;';
                let textClass = 'text-gray-700 hover:bg-rose-50';
                let infoMsg = `${readableDate} — Hari Normal (Tidak ada catatan haid)`;

                if (isToday) {
                    styleStr += 'background: #fb7185; color: #ffffff; box-shadow: 0 4px 10px rgba(251, 113, 133, 0.45);';
                    textClass = '';
                    infoMsg = `${readableDate} — Hari Ini${isPeriod ? ' (Sedang Haid)' : (isFertile ? ' (Masa Subur)' : '')}`;
                } else if (isPeriod) {
                    styleStr += 'background: #ffe4e6; color: #e11d48; border: 1.5px solid #fb7185;';
                    textClass = '';
                    infoMsg = `${readableDate} — Hari Haid (Sesuai Data Siklus)`;
                } else if (isFertile) {
                    styleStr += 'background: #ecfccb; border: 2px solid #84cc16; color: #365314;';
                    textClass = '';
                    infoMsg = `${readableDate} — Perkiraan Masa Subur / Ovulasi`;
                }

                grid.innerHTML += `<div class="flex items-center justify-center py-0.5"><button type="button" onclick="selectCalDate('${infoMsg}')" style="${styleStr}" class="flex items-center justify-center rounded-full text-xs font-extrabold transition ${textClass}">${d}</button></div>`;
            }
        }


        function changeCalMonth(step) {
            currentCalMonth += step;
            if (currentCalMonth < 0) { currentCalMonth = 11; currentCalYear -= 1; }
            else if (currentCalMonth > 11) { currentCalMonth = 0; currentCalYear += 1; }
            document.getElementById('cal-month-select').value = currentCalMonth;
            document.getElementById('cal-year-select').value = currentCalYear;
            renderFullCalendar();
        }

        function resetCalToday() {
            currentCalMonth = {{ $today->month - 1 }};
            currentCalYear = {{ $today->year }};
            document.getElementById('cal-month-select').value = currentCalMonth;
            document.getElementById('cal-year-select').value = currentCalYear;
            renderFullCalendar();
            selectCalDate("{{ $today->translatedFormat('d F Y') }} — Hari Ini");
        }

        function selectCalDate(msg) {
            const box = document.getElementById('cal-selected-info');
            if (box) box.innerText = msg;
        }

        const initMonthSelect = document.getElementById('cal-month-select');
        if (initMonthSelect) { initMonthSelect.value = currentCalMonth; renderFullCalendar(); }

        if (initialTodayMood) {
            setMood(initialTodayMood, false);
        } else {
            renderWeeklyMoodRecap();
        }
                const cyclesByYearData = {!! json_encode($allCyclesByYear) !!};
        const shortMonths12 = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function renderYearlyCycleChart() {
            const yearSelect = document.getElementById('cycle-year-filter');
            const svgEl = document.getElementById('yearly-cycle-svg');
            if (!yearSelect || !svgEl) return;

            const selectedYear = yearSelect.value;
            const yearRecords = cyclesByYearData[selectedYear] || {};

            let svgContent = `
                <defs>
                    <linearGradient id="yearlyGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#84cc16" stop-opacity="0.32"/>
                        <stop offset="100%" stop-color="#84cc16" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <!-- Garis Acuan Normal 28 Hari -->
                <line x1="30" y1="80" x2="630" y2="80" stroke="#fecdd3" stroke-width="1.5" stroke-dasharray="4 4"/>
                <text x="632" y="76" font-size="8.5" font-weight="bold" fill="#fda4af" text-anchor="end">Normal (28h)</text>
            `;

            const points = [];
            for (let m = 1; m <= 12; m++) {
                const x = 35 + ((m - 1) * (590 / 11));
                // Label 12 Bulan Jan - Des selalu tampil di bawah
                svgContent += `<text x="${x}" y="162" font-size="10.5" font-weight="bold" fill="#6b7280" text-anchor="middle">${shortMonths12[m - 1]}</text>`;

                if (yearRecords[m] !== undefined) {
                    const days = yearRecords[m];
                    const clamped = Math.max(18, Math.min(60, days));
                    const y = Math.round(135 - ((clamped - 18) / 42) * 105);
                    points.push({ x, y, days });
                } else {
                    // Titik abu-abu kecil untuk bulan yang belum ada data
                    svgContent += `<circle cx="${x}" cy="138" r="3" fill="#e5e7eb"/>`;
                }
            }

            if (points.length > 1) {
                let pathD = '';
                points.forEach((p, idx) => {
                    pathD += (idx === 0 ? `M${p.x},${p.y}` : ` L${p.x},${p.y}`);
                });
                const areaD = `${pathD} L${points[points.length - 1].x},140 L${points[0].x},140 Z`;
                svgContent += `<path d="${areaD}" fill="url(#yearlyGrad)"/>`;
                svgContent += `<path d="${pathD}" fill="none" stroke="#65a30d" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>`;
            }

            points.forEach(p => {
                const isNorm = (p.days >= 21 && p.days <= 35);
                const dotColor = isNorm ? '#84cc16' : '#fb7185';
                svgContent += `<circle cx="${p.x}" cy="${p.y}" r="5.5" fill="${dotColor}" stroke="#ffffff" stroke-width="2"/>`;
                svgContent += `<text x="${p.x}" y="${p.y - 10}" font-size="10" font-weight="bold" fill="#1f2937" text-anchor="middle">${p.days}h</text>`;
            });

            if (points.length === 0) {
                svgContent += `<text x="330" y="65" font-size="11.5" font-weight="bold" fill="#9ca3af" text-anchor="middle">Belum ada perbandingan siklus di tahun ${selectedYear} (catat min. 2x haid)</text>`;
            }

            svgEl.innerHTML = svgContent;

            // Update Badge Status & Keterangan Bawah
            const badge = document.getElementById('cycle-status-badge');
            const avgText = document.getElementById('cycle-avg-text');
            const noteText = document.getElementById('cycle-note-text');

            if (points.length > 0) {
                const sum = points.reduce((acc, item) => acc + item.days, 0);
                const avg = Math.round(sum / points.length);
                const reg = (avg >= 21 && avg <= 35);
                if (avgText) avgText.innerText = `${avg} Hari`;
                if (noteText) noteText.innerText = reg ? 'Stabil & Sehat ✨' : 'Fluktuatif, pantau rutin 💡';
                if (badge) {
                    badge.innerText = reg ? '● Siklus Teratur' : '● Tidak Teratur';
                    badge.style.background = reg ? '#ecfccb' : '#ffe4e6';
                    badge.style.color = reg ? '#365314' : '#e11d48';
                    badge.style.borderColor = reg ? '#84cc16' : '#fb7185';
                }
            } else {
                if (avgText) avgText.innerText = '28 Hari';
                if (noteText) noteText.innerText = 'Standar medis 28 hari';
                if (badge) {
                    badge.innerText = `● Tahun ${selectedYear}`;
                    badge.style.background = '#fff1f2';
                    badge.style.color = '#fb7185';
                    badge.style.borderColor = '#fecdd3';
                }
            }
        }

        renderYearlyCycleChart();

    </script>
</x-app-layout>
