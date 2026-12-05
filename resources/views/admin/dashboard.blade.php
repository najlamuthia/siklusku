<x-app-layout>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body, input, textarea, button, a, span, p, h1, h2, h3 {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        }
        @keyframes buddyDance {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-6px) rotate(3deg); }
        }
        @keyframes adminCloudDrift {
            0%, 100% { transform: translateX(-10px); }
            50% { transform: translateX(10px); }
        }
        @keyframes adminDataRise {
            0% { transform: translateY(18px) scale(0.85); opacity: 0; }
            50% { opacity: 0.65; }
            100% { transform: translateY(-42px) scale(1.1); opacity: 0; }
        }
        @keyframes adminNodePulse {
            0%, 100% { opacity: 0.25; transform: scale(0.9); }
            50% { opacity: 0.85; transform: scale(1.2); }
        }
        .animate-dance {
            animation: buddyDance 1.8s infinite ease-in-out;
        }
    </style>

    <!-- Latar Belakang Pemandangan Alam -->
    <div style="position: fixed; inset: 0; z-index: 0; background: linear-gradient(180deg, #f9dec9 0%, #fdebd8 55%, #e8f5d6 100%); pointer-events: none; overflow: hidden;">
        <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMax slice" style="width: 100%; height: 100%;">
            <g fill="#ffffff" fill-opacity="0.75">
                <circle cx="190" cy="140" r="28"/><circle cx="225" cy="132" r="36"/><circle cx="265" cy="142" r="26"/>
                <rect x="185" y="140" width="85" height="28" rx="14"/>
            </g>
            <g fill="#ffffff" fill-opacity="0.7">
                <circle cx="1140" cy="110" r="24"/><circle cx="1172" cy="102" r="32"/><circle cx="1208" cy="112" r="22"/>
                <rect x="1135" y="110" width="78" height="24" rx="12"/>
            </g>
            <path fill="#a3b18a" fill-opacity="0.55" d="M0,690 C280,610 560,720 880,650 C1150,590 1320,640 1440,670 L1440,900 L0,900 Z"/>
            <path fill="#84a955" d="M0,740 C340,670 690,780 1080,700 C1260,665 1370,695 1440,720 L1440,900 L0,900 Z"/>
            <g transform="translate(85, 610)">
                <rect x="26" y="95" width="12" height="35" fill="#7f5539"/>
                <polygon points="32,10 5,65 59,65" fill="#588157"/>
                <polygon points="32,35 0,98 64,98" fill="#3a5a40"/>
            </g>
            <g transform="translate(1260, 580) scale(1.15)">
                <rect x="26" y="95" width="12" height="40" fill="#7f5539"/>
                <polygon points="32,8 4,65 60,65" fill="#588157"/>
                <polygon points="32,34 -2,100 66,100" fill="#3a5a40"/>
            </g>
            <path fill="#a7c957" d="M0,800 C380,750 780,840 1200,775 C1330,755 1400,770 1440,785 L1440,900 L0,900 Z"/>
        </svg>
    </div>

    <!-- Konten Utama Panel Admin -->
    <div style="position: relative; z-index: 10;" class="min-h-screen py-6 px-4">
        <div class="max-w-4xl mx-auto space-y-6">

                       <!-- Bar Navigasi Atas -->
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;" class="px-1">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <img src="{{ asset('logosiklus.png') }}" alt="Logo SiklusKu" style="width: 30px; height: 30px; object-fit: contain;">
                    <span class="text-xl sm:text-2xl font-extrabold text-gray-800 tracking-tight" style="white-space: nowrap;">Siklus<span style="color: #fb7185;">Ku</span></span>
                    <span style="background: #ecfccb; color: #365314; border: 1.5px solid #a3e635; white-space: nowrap;" class="hidden sm:inline-block text-xs font-extrabold px-3 py-1 rounded-full">Panel Admin</span>
                </div>

                <div style="display: flex; align-items: center; gap: 6px;">
                    <a href="{{ route('profile.edit') }}" style="background: rgba(255, 255, 255, 0.9); white-space: nowrap;" class="text-xs font-bold text-gray-700 hover:bg-white px-3.5 py-2 rounded-full transition">Profil</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: #65a30d; color: #ffffff; white-space: nowrap;" class="text-xs font-bold px-3.5 py-2 rounded-full hover:opacity-90 transition">Keluar</button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div style="background: #ecfccb; border: 1.5px solid #84cc16; color: #365314;" class="px-4 py-3 rounded-2xl text-sm font-bold shadow-sm">
                    ✨ {{ session('success') }}
                </div>
            @endif

            <!-- Kartu Header Admin (Dengan Animasi Cloud Server & Data Pulse Transparan) -->
            <div style="position: relative; overflow: hidden; background: linear-gradient(180deg, #ecfccb 0%, #f7fee7 65%, #ffffff 100%); border: 2px solid #84cc16;" class="rounded-3xl p-6 shadow-sm text-center">
                <div style="position: absolute; inset: 0; pointer-events: none; z-index: 0; overflow: hidden;">
                    <svg viewBox="0 0 800 260" preserveAspectRatio="xMidYMax slice" style="width: 100%; height: 100%; opacity: 0.8;">
                        <g fill="#ffffff" style="animation: adminCloudDrift 5s infinite ease-in-out;">
                            <circle cx="85" cy="58" r="22"/><circle cx="115" cy="50" r="28"/><circle cx="145" cy="60" r="20"/>
                            <rect x="80" y="58" width="70" height="22" rx="11"/>
                        </g>
                        <g fill="#ffffff" style="animation: adminCloudDrift 5.6s infinite ease-in-out 0.9s;">
                            <circle cx="640" cy="62" r="24"/><circle cx="672" cy="54" r="30"/><circle cx="705" cy="64" r="22"/>
                            <rect x="635" y="62" width="75" height="24" rx="12"/>
                        </g>
                        <path d="M165,70 Q240,115 290,85" stroke="#84cc16" stroke-width="1.8" stroke-dasharray="4 4" fill="none" opacity="0.45"/>
                        <path d="M625,74 Q550,115 500,85" stroke="#84cc16" stroke-width="1.8" stroke-dasharray="4 4" fill="none" opacity="0.45"/>
                        <circle cx="290" cy="85" r="5" fill="#65a30d" style="animation: adminNodePulse 2.4s infinite;"/>
                        <circle cx="500" cy="85" r="5" fill="#65a30d" style="animation: adminNodePulse 2.8s infinite 0.6s;"/>
                        <rect x="190" y="185" width="8" height="8" rx="2" fill="#84cc16" style="animation: adminDataRise 3.6s infinite ease-in-out;"/>
                        <rect x="605" y="180" width="8" height="8" rx="2" fill="#65a30d" style="animation: adminDataRise 4.4s infinite ease-in-out 1.1s;"/>
                        <path fill="#d9f99d" fill-opacity="0.75" d="M0,205 C220,170 580,170 800,205 L800,260 L0,260 Z"/>
                        <path fill="#bef264" fill-opacity="0.6" d="M0,228 C260,195 540,195 800,228 L800,260 L0,260 Z"/>
                    </svg>
                </div>

                <div style="position: relative; z-index: 10;">
                    <div class="flex justify-center mb-2">
                        <svg style="width: 90px; height: 90px;" class="animate-dance" viewBox="0 0 130 130" fill="none">
                            <ellipse cx="65" cy="116" rx="26" ry="5" fill="#1f2937" fill-opacity="0.12"/>
                            <path d="M28 68 C16 62, 12 50, 20 46" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M102 68 C114 62, 118 50, 110 46" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M52 102 L50 113 M44 113 L53 113" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M78 102 L80 113 M77 113 L86 113" stroke="#1f2937" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M65 26 C84 26, 98 37, 100 54 C107 62, 106 78, 97 87 C92 98, 78 104, 65 104 C52 104, 38 98, 33 87 C24 78, 23 62, 30 54 C32 37, 46 26, 65 26 Z" fill="#dcff2e" stroke="#1f2937" stroke-width="3.5" stroke-linejoin="round"/>
                            <path d="M60 25 C52 16, 46 24, 57 27 C49 32, 54 38, 61 29" fill="#fb7185" stroke="#1f2937" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M64 25 C72 16, 78 24, 67 27 C75 32, 70 38, 63 29" fill="#fb7185" stroke="#1f2937" stroke-width="2.5" stroke-linejoin="round"/>
                            <circle cx="62" cy="27" r="3" fill="#ffffff" stroke="#1f2937" stroke-width="2"/>
                            <circle cx="51" cy="62" r="4.5" fill="#1f2937"/>
                            <circle cx="79" cy="62" r="4.5" fill="#1f2937"/>
                            <circle cx="52.5" cy="60.5" r="1.5" fill="#ffffff"/>
                            <circle cx="80.5" cy="60.5" r="1.5" fill="#ffffff"/>
                            <path d="M38 71 L41 67 M42 72 L45 68 M46 72 L49 68" stroke="#65a30d" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M82 72 L85 68 M86 72 L89 68 M90 71 L93 67" stroke="#65a30d" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M58 72 Q62 77 65 72 Q68 77 72 72" stroke="#1f2937" stroke-width="3" stroke-linecap="round" fill="none"/>
                            <path d="M18 32 L18 40 M14 36 L22 36" stroke="#84cc16" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M112 28 L112 34 M109 31 L115 31" stroke="#84cc16" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <p style="color: #65a30d;" class="text-xs font-extrabold uppercase tracking-wider">Monitoring Cloud & Edukasi</p>
                    <h1 class="text-2xl font-extrabold text-gray-900 mt-0.5">Halo, {{ Auth::user()->name }}!</h1>
                    <p class="text-xs text-gray-500 mt-1 max-w-md mx-auto">Kelola statistik pengguna cloud dan publikasikan artikel kesehatan ke dashboard pengguna.</p>

                    <div class="mt-3">
                        <span style="background: #ecfccb; color: #365314; border: 1.5px solid #a3e635;" class="inline-block text-xs font-extrabold px-4 py-1.5 rounded-full">
                            ● Cloud Server Aktif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Grid Kartu Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div style="background: #ffffff; border: 2px solid #84cc16;" class="rounded-3xl p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">Total Pengguna Terdaftar</p>
                        <p style="color: #65a30d;" class="text-3xl font-extrabold mt-1">{{ $totalUsers }} Pengguna</p>
                        <p class="text-xs text-gray-500 mt-1">Tersimpan aman di Cloud Database</p>
                    </div>
                    <div style="width: 52px; height: 52px; background: #ecfccb; color: #65a30d;" class="rounded-2xl flex items-center justify-center shrink-0">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>

                <div style="background: #ffffff; border: 2px solid #84cc16;" class="rounded-3xl p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">Total Catatan Siklus Masuk</p>
                        <p style="color: #65a30d;" class="text-3xl font-extrabold mt-1">{{ $totalLogs }} Catatan</p>
                        <p class="text-xs text-gray-500 mt-1">Data privasi terenkripsi per akun pengguna</p>
                    </div>
                    <div style="width: 52px; height: 52px; background: #ecfccb; color: #65a30d;" class="rounded-2xl flex items-center justify-center shrink-0">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Form Publikasikan Tips Kesehatan -->
            <div style="background: #ffffff; border: 2px solid #84cc16;" class="rounded-3xl p-6 shadow-sm">
                <h3 class="text-base font-extrabold text-gray-800">Publikasikan Tips Kesehatan ke Dashboard User</h3>
                <p class="text-xs text-gray-400 mt-0.5 mb-4">Artikel yang diterbitkan akan langsung tampil di kartu Wawasan Harian pengguna</p>

                <form action="{{ route('admin.tips.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Judul Tips / Artikel Singkat</label>
                        <input type="text" name="title" required placeholder="Contoh: Cara Meredakan Nyeri Haid Secara Alami" class="w-full rounded-xl border-lime-200 text-sm focus:border-lime-500 focus:ring-lime-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Isi Tips Kesehatan</label>
                        <textarea name="content" rows="3" required placeholder="Tuliskan saran kesehatan yang akan tampil di halaman pengguna..." class="w-full rounded-xl border-lime-200 text-sm focus:border-lime-500 focus:ring-lime-500"></textarea>
                    </div>

                    <button type="submit" style="background: #65a30d; box-shadow: 0 4px 12px rgba(101, 163, 13, 0.3);" class="text-white font-extrabold text-sm px-6 py-3 rounded-xl hover:opacity-95 transition">
                        + Publikasikan Tips ke Cloud
                    </button>
                </form>
            </div>
            <!-- Daftar Tips Kesehatan yang Sudah Dipublikasikan -->
            <div style="background: #ffffff; border: 2px solid #84cc16;" class="rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-gray-800">Daftar Tips Kesehatan Terpublikasi</h3>
                        <p class="text-xs text-gray-400">Kelola atau hapus artikel edukasi yang tampil di dashboard pengguna</p>
                    </div>
                    <span style="background: #65a30d; color: #ffffff;" class="text-xs font-extrabold px-3 py-1 rounded-full">
                        {{ $tips->count() }} Artikel
                    </span>
                </div>

                @if($tips->count() > 0)
                    <div class="space-y-3">
                        @foreach($tips as $tip)
                            <div style="background: #f7fee7; border: 1.5px solid #d9f99d;" class="flex items-start justify-between gap-4 p-4 rounded-2xl">
                                <div>
                                    <h4 class="text-sm font-extrabold text-gray-800">{{ $tip->title }}</h4>
                                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $tip->content }}</p>
                                    <span style="color: #65a30d;" class="inline-block text-[11px] font-bold mt-2">
                                        Diterbitkan {{ $tip->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <form id="delete-tip-{{ $tip->id }}" action="{{ route('admin.tips.destroy', $tip->id) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="openAdminDeleteModal('delete-tip-{{ $tip->id }}', 'Hapus Tips Kesehatan?', 'Artikel ini akan dihapus permanen dan tidak lagi tampil di dashboard pengguna.')" style="border: 1.5px solid #e11d48; color: #e11d48;" class="text-xs bg-white hover:bg-rose-50 font-extrabold px-3.5 py-1.5 rounded-xl transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="background: #f7fee7; border: 1.5px dashed #bef264;" class="text-center py-6 px-4 rounded-2xl">
                        <p class="text-xs font-bold text-gray-500">Belum ada artikel tips yang dipublikasikan.</p>
                    </div>
                @endif
            </div>

            <!-- Daftar Pengguna Terdaftar -->
            <div style="background: #ffffff; border: 2px solid #84cc16;" class="rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-gray-800">Daftar Pengguna Terdaftar</h3>
                        <p class="text-xs text-gray-400">Monitoring akun pengguna aktif di sistem cloud</p>
                    </div>
                    <span style="background: #ecfccb; color: #365314; border: 1px solid #a3e635;" class="text-xs font-extrabold px-3 py-1 rounded-full">
                        {{ $users->count() }} Akun
                    </span>
                </div>

                @if($users->count() > 0)
                    <div class="space-y-3">
                        @foreach($users as $u)
                            <div style="background: #f7fee7; border: 1.5px solid #d9f99d;" class="flex items-center justify-between gap-4 p-4 rounded-2xl">
                                <div>
                                    <p class="text-sm font-extrabold text-gray-800">{{ $u->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $u->email }}</p>
                                    <span style="color: #65a30d;" class="inline-block text-[11px] font-bold mt-1">
                                        Bergabung {{ $u->created_at->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <form id="delete-user-{{ $u->id }}" action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="openAdminDeleteModal('delete-user-{{ $u->id }}', 'Hapus Akun Pengguna?', 'Akun {{ addslashes($u->name) }} beserta seluruh riwayat siklusnya akan dihapus permanen.')" style="border: 1.5px solid #e11d48; color: #e11d48;" class="text-xs bg-white hover:bg-rose-50 font-extrabold px-3.5 py-1.5 rounded-xl transition">
                                        Hapus Akun
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="background: #f7fee7; border: 1.5px dashed #bef264;" class="text-center py-6 px-4 rounded-2xl">
                        <p class="text-xs font-bold text-gray-500">Belum ada pengguna yang terdaftar.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Pop-up Modal Konfirmasi Hapus (Seragam dengan Dashboard User) -->
    <div id="admin-delete-modal" onclick="closeAdminDeleteModal()" style="background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); padding: 20px;" class="fixed inset-0 hidden items-center justify-center z-50">
        <div onclick="event.stopPropagation()" style="max-width: 380px; width: 100%; background: #ffffff; border: 2px solid #84cc16; border-radius: 28px; padding: 26px;" class="shadow-2xl mx-auto text-center">
            <div style="width: 56px; height: 56px; background: #ffe4e6; color: #e11d48;" class="rounded-full flex items-center justify-center mx-auto mb-4">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
            </div>
            <h3 id="admin-del-title" class="text-lg font-extrabold text-gray-900">Hapus Data?</h3>
            <p id="admin-del-desc" class="text-xs text-gray-500 mt-1.5 leading-relaxed">Tindakan ini tidak dapat dibatalkan.</p>
            <div class="grid grid-cols-2 gap-3 mt-6">
                <button type="button" onclick="closeAdminDeleteModal()" style="background: #f7fee7; color: #365314; border: 1.5px solid #bef264;" class="py-2.5 rounded-2xl text-xs font-extrabold hover:bg-lime-100 transition">Batal</button>
                <button type="button" onclick="confirmAdminDelete()" style="background: #e11d48; box-shadow: 0 4px 12px rgba(225, 29, 72, 0.3);" class="py-2.5 rounded-2xl text-xs font-extrabold text-white hover:opacity-95 transition">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        let adminFormToDelete = null;
        function openAdminDeleteModal(formId, title, desc) {
            adminFormToDelete = formId;
            document.getElementById('admin-del-title').innerText = title;
            document.getElementById('admin-del-desc').innerText = desc;
            const modal = document.getElementById('admin-delete-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeAdminDeleteModal() {
            adminFormToDelete = null;
            const modal = document.getElementById('admin-delete-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function confirmAdminDelete() {
            if (adminFormToDelete) {
                const form = document.getElementById(adminFormToDelete);
                if (form) form.submit();
            }
        }
    </script>
</x-app-layout>
