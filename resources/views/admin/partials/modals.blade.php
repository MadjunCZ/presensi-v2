<!-- MODAL 1: TAMBAH / EDIT KEGIATAN -->
<div id="kegiatanModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-3 sm:p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col overflow-hidden animate-fade-up">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <h3 id="kegiatanModalTitle" class="text-base font-bold text-slate-800">Tambah Kegiatan Baru</h3>
      <button type="button" onclick="closeModal('kegiatanModal')" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="kegiatanForm" class="p-5 space-y-4 overflow-y-auto">
      <input type="hidden" id="kegId" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kegiatan <span class="text-red-500">*</span></label>
          <input type="text" id="kegNama" required placeholder="Contoh: Apel Pagi & Pembinaan Pegawai" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Instruksi Singkat</label>
          <input type="text" id="kegKeterangan" placeholder="Silakan isi data kehadiran dengan benar" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
          <input type="date" id="kegTanggal" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
            <input type="time" id="kegJamMulai" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai <span class="text-red-500">*</span></label>
            <input type="time" id="kegJamSelesai" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lokasi <span class="text-red-500">*</span></label>
          <input type="text" id="kegLokasi" required placeholder="Alun-Alun Nganjuk" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
          <select id="kegStatus" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 bg-white">
            <option value="Aktif">Aktif</option>
            <option value="Terjadwal">Terjadwal</option>
            <option value="Selesai">Selesai</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
        <label for="kegAktifFoto" class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50/70 cursor-pointer">
          <div class="min-w-0">
            <p class="text-xs font-semibold text-slate-800 flex items-center gap-1.5"><i data-lucide="camera" class="w-3.5 h-3.5 text-emerald-600"></i><span>Wajib Foto Kehadiran</span></p>
            <p class="text-[11px] text-slate-500 mt-0.5">Aktifkan selfie / upload foto bukti</p>
          </div>
          <div class="relative inline-flex items-center flex-shrink-0">
            <input type="checkbox" id="kegAktifFoto" checked class="sr-only peer" />
            <div class="w-10 h-5 bg-slate-300 rounded-full peer peer-checked:bg-emerald-600 transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5"></div>
          </div>
        </label>
        <label for="kegValidasiGps" class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50/70 cursor-pointer">
          <div class="min-w-0">
            <p class="text-xs font-semibold text-slate-800 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-600"></i><span>Validasi Lokasi GPS</span></p>
            <p class="text-[11px] text-slate-500 mt-0.5">Wajib berada dalam radius lokasi</p>
          </div>
          <div class="relative inline-flex items-center flex-shrink-0">
            <input type="checkbox" id="kegValidasiGps" checked class="sr-only peer" />
            <div class="w-10 h-5 bg-slate-300 rounded-full peer peer-checked:bg-emerald-600 transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5"></div>
          </div>
        </label>
      </div>

      <div id="kegGpsDisabledNote" class="hidden items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-amber-50 border border-amber-200/80 text-xs text-amber-800">
        <i data-lucide="info" class="w-4 h-4 text-amber-600 flex-shrink-0"></i>
        <span>Validasi lokasi GPS dinonaktifkan. Peserta dapat mengisi absensi dari mana saja.</span>
      </div>

      <div id="kegGpsSection" class="space-y-2.5 pt-1">
        <div class="flex items-center justify-between">
          <label class="text-xs font-semibold text-slate-700">Titik Lokasi GPS (Cari nama tempat, paste koordinat, atau geser pin)</label>
          <span class="text-[11px] font-semibold text-emerald-700">Radius: <span id="kegRadiusLabel">100</span> m</span>
        </div>

        <div class="relative">
          <div class="flex gap-2">
            <div class="relative flex-1">
              <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
              <input type="text" id="adminMapSearchInput" placeholder="Ketik tempat atau paste koordinat: -7.611145, 111.901695" autocomplete="off" class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300" />
            </div>
            <button type="button" id="adminMapSearchBtn" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold flex items-center gap-1.5 flex-shrink-0">
              <i data-lucide="map-pin" class="w-3.5 h-3.5"></i><span>Cari</span>
            </button>
          </div>
          <div id="adminMapSearchResults" class="hidden absolute left-0 right-0 top-full mt-1 z-[500] bg-white rounded-xl border border-slate-200 shadow-lg max-h-52 overflow-y-auto divide-y divide-slate-100"></div>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
          <span class="text-slate-400 font-medium">Cepat:</span>
          <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200" data-name="Alun-Alun Nganjuk" data-lat="-7.6051" data-lng="111.9035">Alun-Alun Nganjuk</button>
          <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200" data-name="Kantor Kemenag Kab. Nganjuk" data-lat="-7.6042" data-lng="111.9012">Kemenag Nganjuk</button>
          <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200" data-name="Gedung Wanita Nganjuk" data-lat="-7.6029" data-lng="111.9061">Gedung Wanita</button>
          <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200" data-name="Pendopo Kab. Nganjuk" data-lat="-7.6041" data-lng="111.9037">Pendopo</button>
        </div>

        <div class="relative z-0 isolate w-full h-56 rounded-xl border border-slate-200 overflow-hidden bg-slate-100">
          <div id="adminMap" class="w-full h-full"></div>
          <div class="absolute top-2 right-2 z-[400] inline-flex rounded-lg bg-white/95 p-0.5 shadow border border-slate-200">
            <button type="button" id="adminMapStreetBtn" class="px-2.5 py-1 text-[11px] font-semibold rounded-md bg-emerald-600 text-white">Peta</button>
            <button type="button" id="adminMapSatBtn" class="px-2.5 py-1 text-[11px] font-semibold rounded-md text-slate-600 hover:bg-slate-100">Satelit</button>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
          <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">Latitude</label>
            <input type="number" step="any" id="kegLat" required class="w-full px-3 py-1.5 text-xs font-mono rounded-lg border border-slate-300" />
          </div>
          <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">Longitude</label>
            <input type="number" step="any" id="kegLng" required class="w-full px-3 py-1.5 text-xs font-mono rounded-lg border border-slate-300" />
          </div>
          <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">Radius (50m - 500m)</label>
            <input type="range" id="kegRadius" min="50" max="500" step="25" value="100" class="w-full accent-emerald-600 mt-1.5" />
          </div>
        </div>
      </div>

      <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" onclick="closeModal('kegiatanModal')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan Kegiatan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 2: QR CODE LINK KEGIATAN -->
<div id="qrModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-up">
    <div class="bg-gradient-to-br from-[#007A4D] to-[#005C3A] text-white px-5 py-4 flex items-center justify-between">
      <div>
        <p class="text-[11px] text-emerald-100 uppercase tracking-wider font-semibold">QR Code Absensi</p>
        <h3 id="qrModalTitle" class="text-base font-bold leading-snug">Nama Kegiatan</h3>
      </div>
      <button type="button" onclick="closeModal('qrModal')" class="p-1.5 rounded-lg text-emerald-100 hover:bg-white/10"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div class="p-5 text-center space-y-4">
      <p id="qrModalSubtitle" class="text-xs text-slate-500"></p>
      <div id="qrStatusNotice" class="rounded-xl px-3.5 py-2.5 text-xs font-medium text-left flex items-start gap-2 border"></div>
      <div class="inline-flex p-4 rounded-2xl bg-white border-2 border-emerald-100 shadow-sm">
        <canvas id="qrCanvas" width="220" height="220"></canvas>
      </div>
      <div class="bg-slate-50 rounded-xl border border-slate-200 px-3 py-2 flex items-center gap-2">
        <input type="text" id="qrLinkInput" readonly class="w-full bg-transparent text-xs font-mono text-slate-600 focus:outline-none" />
        <button type="button" id="btnQrCopyLink" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold flex-shrink-0">Salin</button>
        <a id="btnQrOpenLink" href="#" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold flex-shrink-0">Buka</a>
      </div>
      <button type="button" id="btnQrShareWa" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-semibold shadow-xs transition">
        <i data-lucide="share-2" class="w-4 h-4"></i>
        <span>Share ke WhatsApp</span>
      </button>
      <div class="grid grid-cols-2 gap-2.5 pt-1">
        <button type="button" id="btnQrDownloadPng" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition">
          <i data-lucide="download" class="w-4 h-4"></i><span>Download Poster</span>
        </button>
        <button type="button" id="btnQrPrint" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
          <i data-lucide="printer" class="w-4 h-4"></i><span>Cetak QR</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 3: DETAIL BUKTI KEHADIRAN -->
<div id="detailAbsensiModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-up">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <h3 class="text-base font-bold text-slate-800">Detail Bukti Kehadiran</h3>
      <button type="button" onclick="closeModal('detailAbsensiModal')" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div id="detailAbsensiBody" class="p-5 space-y-4 text-xs sm:text-sm"></div>
  </div>
</div>

<!-- MODAL 4: TAMBAH / EDIT PEGAWAI -->
<div id="pegawaiModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-up">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <h3 id="pegawaiModalTitle" class="text-base font-bold text-slate-800">Tambah Pegawai</h3>
      <button type="button" onclick="closeModal('pegawaiModal')" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="pegawaiForm" class="p-5 space-y-3.5">
      <input type="hidden" id="pegId" />
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">NIP (18 Digit) <span class="text-red-500">*</span></label>
        <input type="text" id="pegNip" maxlength="18" required placeholder="199806082025051008" class="w-full px-3.5 py-2 text-sm font-mono rounded-xl border border-slate-300" />
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text" id="pegNama" required placeholder="Nama lengkap & gelar" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
        <input type="text" id="pegJabatan" required placeholder="Contoh: Pranata Komputer Ahli Pertama" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan Kerja <span class="text-red-500">*</span></label>
        <input type="text" id="pegSatker" required placeholder="Contoh: Seksi Pendidikan Madrasah" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300" />
      </div>
      <div class="pt-2 flex justify-end gap-2">
        <button type="button" onclick="closeModal('pegawaiModal')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL 5: IMPOR PEGAWAI XLSX -->
<div id="importModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden animate-fade-up">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-800">Impor Data Pegawai (.xlsx)</h3>
        <p class="text-xs text-slate-500">Kolom wajib: <span class="font-mono font-semibold text-slate-700">NIP, Nama, Jabatan, Satuan Kerja</span></p>
      </div>
      <button type="button" onclick="closeModal('importModal')" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div class="p-5 space-y-4 overflow-y-auto">
      <div class="flex flex-wrap items-center justify-between gap-2 bg-emerald-50/70 border border-emerald-200/80 rounded-xl px-4 py-3 text-xs">
        <span class="text-emerald-900">Belum punya format file? Unduh template resmi terlebih dahulu.</span>
        <button type="button" id="btnDownloadTemplateXlsx" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
          <i data-lucide="file-down" class="w-3.5 h-3.5"></i><span>Download Template XLSX</span>
        </button>
      </div>
      <label id="xlsxDropzone" for="xlsxFileInput" class="flex flex-col items-center justify-center border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-2xl p-6 text-center cursor-pointer bg-slate-50/60 transition">
        <input type="file" id="xlsxFileInput" accept=".xlsx,.xls,.csv" class="hidden" />
        <div class="w-11 h-11 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-2"><i data-lucide="file-spreadsheet" class="w-5 h-5"></i></div>
        <p class="text-sm font-semibold text-slate-700">Klik untuk pilih file atau seret file .xlsx ke sini</p>
        <p class="text-xs text-slate-400 mt-1">Mendukung format Excel (.xlsx, .xls)</p>
      </label>
      <div class="flex items-center justify-between gap-3 text-xs bg-slate-50 px-3.5 py-2.5 rounded-xl border border-slate-200">
        <span class="font-semibold text-slate-700">Jika NIP sudah terdaftar:</span>
        <div class="flex items-center gap-4">
          <label class="inline-flex items-center gap-1.5 cursor-pointer"><input type="radio" name="dupMode" value="update" checked class="accent-emerald-600" /><span>Perbarui data</span></label>
          <label class="inline-flex items-center gap-1.5 cursor-pointer"><input type="radio" name="dupMode" value="skip" class="accent-emerald-600" /><span>Lewati</span></label>
        </div>
      </div>
      <div id="importPreviewWrap" class="hidden space-y-2">
        <span id="importSummaryText" class="text-xs font-semibold text-slate-700"></span>
        <div class="max-h-52 overflow-auto border border-slate-200 rounded-xl">
          <table class="w-full text-left text-xs border-collapse">
            <thead class="bg-slate-50 sticky top-0 border-b border-slate-200 text-slate-500">
              <tr><th class="py-2 px-3">NIP</th><th class="py-2 px-3">Nama</th><th class="py-2 px-3">Jabatan</th><th class="py-2 px-3">Satuan Kerja</th><th class="py-2 px-3">Validasi</th></tr>
            </thead>
            <tbody id="importPreviewBody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
      </div>
      <div class="pt-2 border-t border-slate-100 flex justify-end gap-2">
        <button type="button" onclick="closeModal('importModal')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</button>
        <button type="button" id="btnConfirmImport" disabled class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-sm font-semibold">Impor Data Valid</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 6: KONFIRMASI -->
<div id="confirmModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-5 space-y-4 animate-fade-up">
    <div class="flex items-start gap-3">
      <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0"><i data-lucide="alert-triangle" class="w-5 h-5"></i></div>
      <div>
        <h3 id="confirmTitle" class="text-base font-bold text-slate-800">Konfirmasi</h3>
        <p id="confirmMessage" class="text-xs text-slate-600 mt-1"></p>
      </div>
    </div>
    <div class="flex justify-end gap-2">
      <button type="button" id="confirmCancelBtn" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">Batal</button>
      <button type="button" id="confirmOkBtn" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">Ya, Lanjutkan</button>
    </div>
  </div>
</div>

<!-- TOAST NOTIFICATION -->
<div id="toastContainer" class="no-print fixed bottom-4 right-4 z-50 hidden max-w-sm">
  <div id="toastBox" class="px-4 py-3 rounded-xl shadow-lg text-xs sm:text-sm font-semibold text-white bg-slate-900 animate-fade-up"></div>
</div>

<!-- PRINT AREA -->
<div id="printArea" class="hidden p-8 bg-white text-slate-900"></div>