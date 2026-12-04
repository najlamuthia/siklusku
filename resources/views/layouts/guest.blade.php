<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SiklusKu</title>
    <link rel="icon" type="image/png" href="{{ asset('logosiklus.png') }}?v=3">
    <link rel="shortcut icon" type="image/png" href="{{ asset('logosiklus.png') }}?v=3">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body, input, button, label, a, span, p {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        }
        button[type="submit"] {
            background-color: #fb7185 !important;
            border-color: #fb7185 !important;
            color: #ffffff !important;
            border-radius: 14px !important;
            font-weight: 700 !important;
            text-transform: none !important;
            letter-spacing: 0 !important;
            padding: 10px 22px !important;
            box-shadow: 0 4px 12px rgba(251, 113, 133, 0.35) !important;
            transition: opacity 0.2s ease !important;
        }
        button[type="submit"]:hover {
            opacity: 0.92 !important;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            border-radius: 14px !important;
            border-color: #fecdd3 !important;
            background-color: #fff1f2 !important;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            border-color: #fb7185 !important;
            box-shadow: 0 0 0 3px rgba(251, 113, 133, 0.2) !important;
            background-color: #ffffff !important;
        }
    </style>
    <script src="https://tailwindcss.com"></script>
</head>
<body class="antialiased text-gray-800 relative">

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
            <ellipse cx="260" cy="835" rx="34" ry="16" fill="#9ca3af"/>
            <ellipse cx="1140" cy="845" rx="28" ry="13" fill="#9ca3af"/>
            <g transform="translate(160, 825)">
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



    <!-- Konten Utama Login & Register -->
    <div style="position: relative; z-index: 10;" class="min-h-screen flex flex-col sm:justify-center items-center pt-14 sm:pt-0 px-4">
        <div class="text-center">
            <a href="/" class="inline-flex items-center">
                <span class="font-bold text-2xl tracking-tight text-gray-900">Siklus<span style="color: #fb7185;">Ku</span></span>
            </a>
            <p style="color: #e11d48;" class="text-xs mt-1.5 font-semibold">Pemantau Siklus Menstruasi & Masa Subur Berbasis Cloud</p>
        </div>

        <div style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px); border: 2px solid #fb7185;" class="w-full sm:max-w-md mt-6 px-7 py-6 shadow-lg overflow-hidden rounded-3xl">
            {{ $slot }}

            <!-- Navigasi Cepat Pindah antara Login & Register -->
            <div style="border-top: 1.5px dashed #fecdd3;" class="mt-6 pt-4 text-center">
                @if (request()->routeIs('login'))
                    <p class="text-xs text-gray-600 font-medium">
                        Belum punya akun?
                        <a href="{{ route('register') }}" style="color: #fb7185;" class="font-extrabold hover:underline ml-1">
                            Daftar gratis di sini →
                        </a>
                    </p>
                @elseif (request()->routeIs('register'))
                    <p class="text-xs text-gray-600 font-medium">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" style="color: #fb7185;" class="font-extrabold hover:underline ml-1">
                            Masuk di sini →
                        </a>
                    </p>
                @endif
            </div>
        </div>
    </div>

</body>
</html>
