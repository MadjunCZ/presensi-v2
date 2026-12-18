<!-- TOP HEADER BAR -->
<header class="sticky top-0 z-20 bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
  <div class="flex items-center gap-3 min-w-0">
    <button type="button" id="openSidebarBtn" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">
      <i data-lucide="menu" class="w-5 h-5"></i>
    </button>
    <div class="min-w-0">
      <h1 id="pageTitle" class="text-base sm:text-lg font-bold text-slate-800 truncate">Dashboard Ringkasan</h1>
      <p id="pageSubtitle" class="text-xs text-slate-500 truncate">Terhubung langsung ke database MySQL Laravel</p>
    </div>
  </div>
  <div class="flex items-center gap-2 flex-shrink-0">
    <button type="button" id="btnRefreshAll" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
      <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
      <span class="hidden sm:inline">Muat Ulang</span>
    </button>
    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-xs font-semibold">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      Online
    </span>
  </div>
</header>