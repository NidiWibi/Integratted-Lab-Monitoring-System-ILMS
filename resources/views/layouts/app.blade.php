{{-- [Anggota 1 | dev-anggota1] Task: Layout utama, navbar desktop/iPad, hamburger menu HP, flash alert, footer --}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM-Lab') - Sistem Pencatatan Kerusakan Lab Komputer</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* Simple clean scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 w-full bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-2">
                <!-- Brand / Logo -->
                <div class="flex items-center min-w-0">
                    <a href="{{ route('laporan.index') }}" class="flex items-center space-x-2.5 sm:space-x-3 min-w-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg bg-blue-600 text-white flex items-center justify-center shadow-sm flex-shrink-0">
                            <i class="fa-solid fa-desktop text-base sm:text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <span class="font-bold text-base sm:text-lg text-slate-900 tracking-tight truncate">LabPulse</span>
                                <span class="hidden sm:inline-block text-[11px] font-semibold px-2 py-0.5 rounded bg-blue-100 text-blue-800 whitespace-nowrap">Lab Komputer</span>
                            </div>
                            <p class="text-xs text-slate-500 hidden lg:block truncate">Sistem Pencatatan Kerusakan Fasilitas Lab</p>
                        </div>
                    </a>
                </div>

                <!-- Desktop & Tablet Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1.5 lg:space-x-2 flex-shrink-0">
                    <a href="{{ route('laporan.index') }}" class="px-2.5 lg:px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition {{ (request()->routeIs('laporan.index') || request()->routeIs('home')) && !request()->routeIs('laporan.denah') ? 'text-blue-600 bg-blue-50 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-table-list mr-1.5 text-xs"></i> Laporan
                    </a>

                    <a href="{{ route('laporan.denah') }}" class="px-2.5 lg:px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition {{ request()->routeIs('laporan.denah') ? 'text-blue-600 bg-blue-50 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-grip mr-1.5 text-xs"></i> Denah Meja
                    </a>

                    @auth
                        <a href="{{ route('laporan.print') }}" target="_blank" class="inline-flex items-center px-2.5 lg:px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition">
                            <i class="fa-solid fa-print mr-1.5 text-xs"></i> Cetak Rekap
                        </a>
                    @endauth

                    <!-- New Report Button -->
                    <a href="{{ route('laporan.create') }}" class="inline-flex items-center justify-center px-3 lg:px-3.5 py-2 rounded-lg text-sm font-medium whitespace-nowrap text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition">
                        <i class="fa-solid fa-plus mr-1.5 text-xs"></i>
                        <span>Buat Laporan</span>
                    </a>

                    @auth
                        <div class="flex items-center pl-2 ml-1 border-l border-slate-200 space-x-2">
                            <span class="hidden lg:inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold whitespace-nowrap">
                                <i class="fa-solid fa-user-shield mr-1.5 text-blue-600"></i>
                                {{ auth()->user()->name }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" title="Keluar ({{ auth()->user()->name }})" class="px-2.5 lg:px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap text-rose-600 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 transition">
                                    <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-2.5 lg:px-3 py-2 rounded-lg text-xs lg:text-sm font-medium whitespace-nowrap text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition {{ request()->routeIs('login') ? 'ring-2 ring-blue-500/20 border-blue-600 text-blue-600' : '' }}">
                            <i class="fa-solid fa-user-shield mr-1.5 text-xs text-slate-500"></i>
                            <span>Login Teknisi</span>
                        </a>
                    @endauth
                </nav>

                <!-- Mobile Quick Action + Hamburger -->
                <div class="flex md:hidden items-center space-x-2 flex-shrink-0">
                    <a href="{{ route('laporan.create') }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition whitespace-nowrap">
                        <i class="fa-solid fa-plus mr-1"></i> Lapor
                    </a>
                    <button
                        type="button"
                        id="mobileMenuToggle"
                        aria-controls="mobileMenu"
                        aria-expanded="false"
                        onclick="toggleMobileMenu()"
                        class="w-9 h-9 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 flex items-center justify-center transition"
                        title="Menu Navigasi"
                    >
                        <i id="mobileMenuIcon" class="fa-solid fa-bars text-sm"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1.5 shadow-md">
            <a href="{{ route('laporan.index') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition {{ (request()->routeIs('laporan.index') || request()->routeIs('home')) && !request()->routeIs('laporan.denah') ? 'text-blue-600 bg-blue-50 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                <i class="fa-solid fa-table-list w-5 text-xs"></i> Daftar Laporan
            </a>

            <a href="{{ route('laporan.denah') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('laporan.denah') ? 'text-blue-600 bg-blue-50 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                <i class="fa-solid fa-grip w-5 text-xs"></i> Denah Meja Lab
            </a>

            @auth
                <a href="{{ route('laporan.print') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa-solid fa-print w-5 text-xs"></i> Cetak Rekap
                </a>
            @endauth

            <a href="{{ route('laporan.create') }}" class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-blue-700 bg-blue-50/70 hover:bg-blue-100 transition">
                <i class="fa-solid fa-plus w-5 text-xs"></i> Buat Laporan Baru
            </a>

            <div class="pt-2 mt-2 border-t border-slate-200">
                @auth
                    <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-slate-50">
                        <span class="text-xs font-semibold text-slate-700 flex items-center">
                            <i class="fa-solid fa-user-shield mr-2 text-blue-600"></i>
                            {{ auth()->user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-white border border-rose-200 hover:bg-rose-50 transition">
                                <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="flex items-center justify-center px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 transition">
                        <i class="fa-solid fa-user-shield mr-2 text-slate-500 text-xs"></i> Login Teknisi / Admin
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    @if(session('success'))
        <div id="flash-alert" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 transition-all">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-check text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-sm text-emerald-900">{{ session('success') }}</p>
                    </div>
                </div>
                <button onclick="document.getElementById('flash-alert').remove()" class="text-emerald-500 hover:text-emerald-800 text-sm p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div id="flash-error" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 transition-all">
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-lg flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-7 h-7 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-sm text-rose-900">{{ session('error') ?? 'Terdapat kesalahan pada input formulir.' }}</p>
                        @if($errors->any())
                            <ul class="text-xs list-disc list-inside mt-1 text-rose-700">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
                <button onclick="document.getElementById('flash-error').remove()" class="text-rose-500 hover:text-rose-800 text-sm p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1 py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-5 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-center sm:text-left text-xs text-slate-500 gap-2">
            <div class="flex items-center space-x-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                <span>Sistem Pencatatan & Monitoring Laboratorium Komputer</span>
            </div>
            <div>
                &copy; {{ date('Y') }} LabPulse - Sistem Pencatatan Kerusakan Lab Komputer.
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const icon = document.getElementById('mobileMenuIcon');
            const btn = document.getElementById('mobileMenuToggle');
            if (!menu || !icon || !btn) {
                return;
            }
            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            icon.className = isHidden ? 'fa-solid fa-xmark text-base' : 'fa-solid fa-bars text-sm';
        }
    </script>

    @yield('scripts')
</body>
</html>
