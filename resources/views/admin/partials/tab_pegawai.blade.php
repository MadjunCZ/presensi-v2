<!-- VIEW 4: MANAJEMEN PEGAWAI -->
<section id="view-pegawai" class="tab-view hidden space-y-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
      <div class="flex flex-1 flex-col sm:flex-row gap-2.5">
        <div class="relative flex-1">
          <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="text" id="searchPegawai" placeholder="Cari NIP, Nama, Jabatan..." class="w-full pl-9 pr-3.5 py-2 text-sm rounded-xl border border-slate-200" />
        </div>
        <select id="filterSatkerPegawai" class="px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white">
          <option value="ALL">Semua Satuan Kerja</option>
        </select>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <button type="button" id="btnOpenImportXlsx" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold shadow-xs transition">
          <i data-lucide="upload" class="w-4 h-4"></i><span>Impor XLSX</span>
        </button>
        <button type="button" id="btnExportPegawaiXlsx" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-emerald-600/60 text-emerald-700 hover:bg-emerald-50 text-xs sm:text-sm font-semibold transition">
          <i data-lucide="download" class="w-4 h-4"></i><span>Export XLSX</span>
        </button>
        <button type="button" id="btnOpenAddPegawai" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-xs transition">
          <i data-lucide="user-plus" class="w-4 h-4"></i><span>Tambah Pegawai</span>
        </button>
      </div>
    </div>

    <div id="bulkDeleteBar" class="hidden items-center justify-between px-3.5 py-2 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
      <span><strong id="selectedCountText">0</strong> pegawai dipilih</span>
      <button type="button" id="btnBulkDeletePegawai" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold">
        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i><span>Hapus Terpilih</span>
      </button>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            <th class="py-3.5 px-4 w-10"><input type="checkbox" id="checkAllPegawai" class="rounded border-slate-300 text-emerald-600" /></th>
            <th class="py-3.5 px-4">NIP (18 Digit)</th>
            <th class="py-3.5 px-4">Nama Lengkap</th>
            <th class="py-3.5 px-4">Jabatan</th>
            <th class="py-3.5 px-4">Satuan Kerja</th>
            <th class="py-3.5 px-5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="pegawaiTableBody" class="divide-y divide-slate-100 text-sm"></tbody>
      </table>
    </div>
  </div>
</section>