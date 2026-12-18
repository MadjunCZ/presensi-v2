<!-- VIEW 1: DASHBOARD -->
<section id="view-dashboard" class="tab-view space-y-6">
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-slate-500">Total Kegiatan</span>
        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i data-lucide="calendar" class="w-4 h-4"></i></span>
      </div>
      <p id="kpiTotalKegiatan" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
      <p class="text-[11px] text-slate-400 mt-0.5">Terdaftar di MySQL</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-slate-500">Kegiatan Aktif</span>
        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><i data-lucide="radio" class="w-4 h-4"></i></span>
      </div>
      <p id="kpiKegiatanAktif" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
      <p class="text-[11px] text-emerald-600 font-medium mt-0.5">Sedang berlangsung</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-slate-500">Total Pegawai</span>
        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i data-lucide="users" class="w-4 h-4"></i></span>
      </div>
      <p id="kpiTotalPegawai" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
      <p class="text-[11px] text-slate-400 mt-0.5">Master data NIP</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-slate-500">Total Kehadiran</span>
        <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center"><i data-lucide="check-circle-2" class="w-4 h-4"></i></span>
      </div>
      <p id="kpiTotalAbsensi" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
      <p class="text-[11px] text-slate-400 mt-0.5">Akumulasi semua kegiatan</p>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-2">
      <div>
        <h2 class="text-sm font-bold text-slate-800">Kegiatan Aktif &amp; Terjadwal</h2>
        <p class="text-xs text-slate-500">Akses cepat QR Code, Share WA, salin link absensi, dan laporan</p>
      </div>
      <button type="button" onclick="switchTab('kegiatan')" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua</button>
    </div>
    <div id="dashActiveList" class="divide-y divide-slate-100"></div>
  </div>
</section>