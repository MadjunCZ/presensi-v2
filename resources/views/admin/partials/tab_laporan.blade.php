<!-- VIEW 3: LAPORAN KEHADIRAN -->
<section id="view-laporan" class="tab-view hidden space-y-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs space-y-4">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
      <div class="flex-1 min-w-0">
        <label for="selectLaporanKegiatan" class="block text-xs font-semibold text-slate-500 mb-1">Pilih Kegiatan</label>
        <select id="selectLaporanKegiatan" class="w-full max-w-md px-3.5 py-2.5 text-sm font-semibold rounded-xl border border-slate-300 bg-white"></select>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <button type="button" id="btnLaporanQr" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold transition">
          <i data-lucide="qr-code" class="w-4 h-4"></i><span>QR Code</span>
        </button>
        <button type="button" id="btnExportLaporanXlsx" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition">
          <i data-lucide="file-spreadsheet" class="w-4 h-4"></i><span>Export Excel</span>
        </button>
        <button type="button" id="btnPrintLaporan" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
          <i data-lucide="printer" class="w-4 h-4"></i><span>Cetak Laporan</span>
        </button>
      </div>
    </div>

    <div id="laporanKegiatanMeta" class="flex flex-wrap items-center gap-2 text-xs text-slate-500 pt-2 border-t border-slate-100"></div>

    <div class="grid grid-cols-3 gap-3 pt-1">
      <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
        <p class="text-[11px] text-slate-500 font-medium">Total Pegawai</p>
        <p id="lapKpiTotal" class="text-xl font-bold text-slate-800 tabular-nums mt-0.5">0</p>
      </div>
      <div class="rounded-xl bg-emerald-50/70 border border-emerald-200/70 p-3">
        <p class="text-[11px] text-emerald-700 font-medium">Sudah Absen</p>
        <p id="lapKpiHadir" class="text-xl font-bold text-emerald-700 tabular-nums mt-0.5">0</p>
      </div>
      <div class="rounded-xl bg-amber-50/70 border border-amber-200/70 p-3">
        <p class="text-[11px] text-amber-700 font-medium">Belum Absen</p>
        <p id="lapKpiBelum" class="text-xl font-bold text-amber-700 tabular-nums mt-0.5">0</p>
      </div>
    </div>

    <div>
      <div class="flex items-center justify-between text-xs mb-1">
        <span class="font-medium text-slate-600">Persentase Kehadiran</span>
        <span id="lapPersenText" class="font-bold text-emerald-700 tabular-nums">0%</span>
      </div>
      <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
        <div id="lapProgressBar" class="h-full bg-emerald-600 rounded-full transition-all duration-300" style="width: 0%"></div>
      </div>
    </div>
  </div>

  <!-- Filter Laporan (Pencarian + Status + Multi-Select Satuan Kerja) -->
  <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col sm:flex-row gap-2.5">
    <div class="relative flex-1">
      <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
      <input type="text" id="searchLaporan" placeholder="Cari NIP, Nama, atau Jabatan..." class="w-full pl-9 pr-3.5 py-2 text-sm rounded-xl border border-slate-200" />
    </div>
    <select id="filterLaporanStatus" class="px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white">
      <option value="ALL">Semua Status</option>
      <option value="HADIR">Sudah Absen</option>
      <option value="BELUM">Belum Absen</option>
    </select>
    <div id="laporanSatkerDropdownWrap" class="relative sm:w-64">
      <button type="button" id="laporanSatkerDropdownBtn" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-between gap-2 text-left transition">
        <span id="laporanSatkerLabel" class="truncate text-slate-700">Semua Satuan Kerja</span>
        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 flex-shrink-0"></i>
      </button>
      <div id="laporanSatkerDropdownMenu" class="hidden absolute right-0 top-full mt-1.5 w-full sm:w-72 z-30 bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="p-2 border-b border-slate-100 space-y-1.5">
          <input type="text" id="laporanSatkerSearch" placeholder="Cari satuan kerja..." class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 focus:outline-none focus:border-emerald-500" />
          <div class="flex items-center justify-between text-[11px] px-0.5">
            <button type="button" id="btnSatkerSelectAll" class="font-semibold text-emerald-700 hover:underline">Pilih Semua</button>
            <button type="button" id="btnSatkerReset" class="font-semibold text-slate-500 hover:text-red-600">Reset (Semua)</button>
          </div>
        </div>
        <div id="laporanSatkerList" class="max-h-56 overflow-y-auto divide-y divide-slate-50"></div>
      </div>
    </div>
  </div>

  <!-- Tabel Laporan -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            <th class="py-3.5 px-4">Pegawai (NIP &amp; Nama)</th>
            <th class="py-3.5 px-4">Jabatan &amp; Satuan Kerja</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-4">Waktu &amp; Metode</th>
            <th class="py-3.5 px-4 text-right">Bukti</th>
          </tr>
        </thead>
        <tbody id="laporanTableBody" class="divide-y divide-slate-100 text-sm"></tbody>
      </table>
    </div>
  </div>
</section>