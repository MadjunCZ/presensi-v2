<!-- VIEW 2: MANAJEMEN KEGIATAN -->
<section id="view-kegiatan" class="tab-view hidden space-y-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="flex flex-1 flex-col sm:flex-row gap-2.5">
      <div class="relative flex-1">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
        <input type="text" id="searchKegiatan" placeholder="Cari nama kegiatan, kode, atau lokasi..." class="w-full pl-9 pr-3.5 py-2 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
      </div>
      <select id="filterStatusKegiatan" class="px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white">
        <option value="ALL">Semua Status</option>
        <option value="Aktif">Aktif</option>
        <option value="Terjadwal">Terjadwal</option>
        <option value="Selesai">Selesai</option>
      </select>
    </div>
    <button type="button" id="btnOpenAddKegiatan" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-xs transition flex-shrink-0">
      <i data-lucide="plus" class="w-4 h-4"></i>
      <span>Tambah Kegiatan</span>
    </button>
  </div>

  <div class="hidden md:block bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            <th class="py-3.5 px-5">Kegiatan &amp; Opsi Validasi</th>
            <th class="py-3.5 px-4">Jadwal</th>
            <th class="py-3.5 px-4">Lokasi &amp; GPS</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="kegiatanTableBody" class="divide-y divide-slate-100 text-sm"></tbody>
      </table>
    </div>
  </div>
  <div id="kegiatanCardList" class="md:hidden space-y-3"></div>
</section>