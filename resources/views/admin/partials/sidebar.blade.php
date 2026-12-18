<!-- Backdrop Sidebar Mobile -->
<div id="sidebarBackdrop" class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs hidden lg:hidden"></div>

<!-- SIDEBAR NAVIGASI -->
<aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-[#005C3A] text-white flex flex-col shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out flex-shrink-0">
  <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between gap-2">
    <div class="flex items-center gap-3 min-w-0">
      <div class="w-9 h-9 flex-shrink-0 flex items-center justify-center">
        <img src="{{ asset('images/logo-kemenag.webp') }}" alt="Logo Kemenag" class="w-9 h-9 object-contain drop-shadow-sm" />
      </div>
      <div class="leading-tight truncate">
        <p class="text-sm font-bold tracking-tight truncate">Admin Absensi</p>
        <p class="text-[11px] text-emerald-200/90 truncate">Kemenag Kab. Nganjuk</p>
      </div>
    </div>
    <button type="button" id="closeSidebarBtn" class="lg:hidden p-1.5 rounded-lg text-emerald-100 hover:bg-white/10">
      <i data-lucide="x" class="w-5 h-5"></i>
    </button>
  </div>

  <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
    <p class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-emerald-200/70">Menu Utama</p>
    <button type="button" data-tab="dashboard" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
      <i data-lucide="layout-dashboard" class="w-4 h-4 flex-shrink-0"></i><span>Dashboard</span>
    </button>
    <button type="button" data-tab="kegiatan" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
      <i data-lucide="calendar-check-2" class="w-4 h-4 flex-shrink-0"></i><span>Manajemen Kegiatan</span>
    </button>
    <button type="button" data-tab="laporan" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
      <i data-lucide="clipboard-list" class="w-4 h-4 flex-shrink-0"></i><span>Laporan Kehadiran</span>
    </button>
    <button type="button" data-tab="pegawai" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
      <i data-lucide="users" class="w-4 h-4 flex-shrink-0"></i><span>Manajemen Pegawai</span>
    </button>
  </nav>

  <div class="p-3 border-t border-white/10 space-y-2">
    <div class="px-3 py-2 rounded-xl bg-white/10 text-xs">
      <p class="font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin Kemenag' }}</p>
      <p class="text-[10px] text-emerald-200 truncate">{{ auth()->user()->email ?? '' }}</p>
    </div>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-red-500/20 hover:bg-red-500/35 text-red-100 text-xs font-semibold transition">
        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
        <span>Keluar (Logout)</span>
      </button>
    </form>
    <p class="text-[10px] text-center text-emerald-200/60">&copy; 2026 Kemenag Kab. Nganjuk</p>
  </div>
</aside>