{{-- ===========================
     SIDEBAR KSP DGRJ
     =========================== --}}
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-blue-800 to-blue-900 shadow-2xl transform transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col"
>
    {{-- Logo & Nama Aplikasi --}}
    <div class="flex items-center gap-3 px-5 py-5 border-b border-blue-700/50">
        <div class="flex-shrink-0 w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-white font-bold text-sm leading-tight truncate">KSP DGRJ</p>
            <p class="text-blue-300 text-xs truncate leading-tight mt-0.5">Dwi Gayatri Reswara Jaya</p>
        </div>
        {{-- Close button mobile --}}
        <button @click="sidebarOpen = false"
                class="lg:hidden flex-shrink-0 p-1 rounded-lg text-blue-300 hover:text-white hover:bg-white/10 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5 scrollbar-thin">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
            @if(request()->routeIs('dashboard'))
                <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
            @endif
        </a>

        {{-- ─── MASTER DATA ─────────────────────────────────── --}}
        <div class="pt-4 pb-1.5 px-3">
            <p class="text-xs font-semibold text-blue-400 uppercase tracking-widest">Master Data</p>
        </div>

        <a href="{{ route('anggota.index') }}"
           class="{{ request()->routeIs('anggota.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Anggota
            @if(request()->routeIs('anggota.*'))
                <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
            @endif
        </a>

        <a href="{{ route('dokumen.index') }}"
           class="{{ request()->routeIs('dokumen.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Dokumen
            @if(request()->routeIs('dokumen.*'))
                <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
            @endif
        </a>

        <a href="{{ route('kategori-dokumen.index') }}"
           class="{{ request()->routeIs('kategori-dokumen.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Kategori Dokumen
            @if(request()->routeIs('kategori-dokumen.*'))
                <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
            @endif
        </a>

        {{-- ─── TRANSAKSI (hanya admin) ──────────────────────── --}}
        @if(auth()->user()->isAdmin())
            <div class="pt-4 pb-1.5 px-3">
                <p class="text-xs font-semibold text-blue-400 uppercase tracking-widest">Transaksi</p>
            </div>

            <a href="{{ route('simpanan.index') }}"
               class="{{ request()->routeIs('simpanan.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Simpanan
                @if(request()->routeIs('simpanan.*'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('pinjaman.index') }}"
               class="{{ request()->routeIs('pinjaman.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Pinjaman
                @if(request()->routeIs('pinjaman.*'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('jaminan.index') }}"
               class="{{ request()->routeIs('jaminan.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Jaminan
                @if(request()->routeIs('jaminan.*'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('angsuran.index') }}"
               class="{{ request()->routeIs('angsuran.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                Angsuran
                @if(request()->routeIs('angsuran.*'))
                    <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
                @endif
            </a>
        @endif

        {{-- ─── LAPORAN ──────────────────────────────────────── --}}
        <div class="pt-4 pb-1.5 px-3">
            <p class="text-xs font-semibold text-blue-400 uppercase tracking-widest">Laporan</p>
        </div>

        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            Laporan Bulanan
            @if(request()->routeIs('laporan.*'))
                <span class="ml-auto w-1.5 h-1.5 bg-white rounded-full"></span>
            @endif
        </a>

    </nav>

    {{-- User info bawah sidebar --}}
    <div class="border-t border-blue-700/50 px-4 py-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="text-white text-sm font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                <p class="text-blue-300 text-xs capitalize">{{ auth()->user()->role }}</p>
            </div>
        </div>
    </div>
</aside>
