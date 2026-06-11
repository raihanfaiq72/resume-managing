<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — CV Builder</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        [x-cloak] { display: none !important; }
        .glass {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .glass-card {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(0,0,0,0.06);
        }
        .sidebar-transition {
            transition: width 0.3s cubic-bezier(0.4,0,0.2,1), opacity 0.25s ease;
        }
        .sidebar-collapsed .sidebar-label { opacity: 0; width: 0; overflow: hidden; }
        .sidebar-collapsed .sidebar-icon { margin-right: 0; }
        .sidebar-collapsed .sidebar-text { display: none; }
        .sidebar-collapsed aside { width: 4rem; }
        .sidebar-collapsed .sidebar-brand span { display: none; }
        .sidebar-collapsed .sidebar-brand { justify-content: center; padding: 0; }
        .sidebar-collapsed .sidebar-user { display: none; }
        .sidebar-collapsed .divider { display: none; }
        .sidebar-collapsed .menu a { justify-content: center; padding: 0.75rem 0; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.25); }
        .btn-apple {
            @apply bg-black text-white hover:bg-gray-800 border-none rounded-xl font-medium transition-all duration-200;
        }
        .btn-apple-outline {
            @apply bg-transparent text-black hover:bg-gray-100 border border-gray-200 rounded-xl font-medium transition-all duration-200;
        }
        .input-apple {
            @apply bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-black/10 focus:border-black outline-none transition-all duration-200;
        }
        .card-apple {
            @apply bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-200;
        }
    </style>
</head>
<body class="bg-[#f5f5f7] text-gray-900 font-sans antialiased" x-data="{ sidebarOpen: true }" :class="sidebarOpen ? '' : 'sidebar-collapsed'">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="sidebar-transition fixed lg:static inset-y-0 left-0 z-30 flex flex-col w-64 bg-white/90 backdrop-blur-xl border-r border-gray-100 shadow-sm" :style="sidebarOpen ? 'width: 16rem' : 'width: 4rem'">
            {{-- Brand --}}
            <div class="sidebar-brand flex items-center h-16 px-5 border-b border-gray-50 gap-3 shrink-0">
                <div class="w-8 h-8 bg-black rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="font-semibold text-sm tracking-tight whitespace-nowrap">CV Builder</span>
            </div>

            {{-- Nav --}}
            <div class="flex-1 overflow-y-auto px-3 py-4">
                <ul class="menu gap-1 text-sm font-medium">
                    <li><a href="{{ route('dashboard') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 @route('dashboard') bg-gray-50 text-black @endroute"><svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg><span class="sidebar-text">Dashboard</span></a></li>
                    <li><a href="{{ route('cv-batches.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 @route('cv-batches.*') bg-gray-50 text-black @endroute"><svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg><span class="sidebar-text">CV Batches</span></a></li>
                    <li><a href="{{ route('section-library.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 @route('section-library.*') bg-gray-50 text-black @endroute"><svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg><span class="sidebar-text">Section Library</span></a></li>
                    <li><a href="{{ route('master-data.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 @route('master-data.*') bg-gray-50 text-black @endroute"><svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg><span class="sidebar-text">Master Data</span></a></li>
                    <li><a href="{{ route('templates.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 @route('templates.*') bg-gray-50 text-black @endroute"><svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg><span class="sidebar-text">Templates</span></a></li>
                    <li><a href="{{ route('cv-batches.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 @route('recruitment.*') bg-gray-50 text-black @endroute"><svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg><span class="sidebar-text">Recruitment</span></a></li>
                </ul>
            </div>

            {{-- User --}}
            @auth
            <div class="sidebar-user border-t border-gray-50 p-3">
                <div class="flex items-center gap-3 px-3 py-2 text-xs text-gray-400">
                    <div class="w-6 h-6 rounded-full bg-black flex items-center justify-center text-white text-[10px] font-bold shrink-0">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <span class="truncate">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="px-3 pt-1">
                    @csrf
                    <button class="text-xs text-gray-400 hover:text-black transition-colors">Sign Out</button>
                </form>
            </div>
            @endauth

            {{-- Toggle --}}
            <button @click="sidebarOpen = !sidebarOpen" class="absolute -right-3 top-20 w-6 h-6 bg-white border border-gray-100 rounded-full flex items-center justify-center shadow-sm hover:shadow-md transition cursor-pointer z-10">
                <svg class="w-3 h-3" :class="sidebarOpen ? '' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
        </aside>

        {{-- Overlay for mobile --}}
        <div x-show="sidebarOpen" class="fixed inset-0 bg-black/20 z-20 lg:hidden" @click="sidebarOpen = false" x-cloak></div>

        {{-- Main --}}
        <main class="flex-1 min-w-0" :style="sidebarOpen ? '' : 'margin-left: 0'">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
