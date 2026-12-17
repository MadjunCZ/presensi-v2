<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Admin Panel Absensi - Kantor Kementerian Agama Kab. Nganjuk</title>
  <link rel="icon" type="image/webp" href="{{ asset('images/logo-kemenag.webp') }}" />

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
          colors: {
            kemenag: {
              50: '#ecfdf5',
              100: '#d1fae5',
              500: '#10b981',
              600: '#059669',
              700: '#047857',
              800: '#065f46',
              900: '#064e3b'
            }
          }
        }
      }
    };
  </script>

  <!-- Leaflet CSS & JS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

  <!-- Lucide Icons (UMD pinned) -->
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.460.0/dist/umd/lucide.min.js"></script>

  <!-- SheetJS (XLSX) dari cdnjs -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

  <!-- QRious untuk QR Code dari cdnjs -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

  <style>
    body {
      font-family: 'Inter', system-ui, sans-serif;
      background-color: #f8fafc;
      -webkit-tap-highlight-color: transparent;
    }
    .leaflet-container {
      z-index: 10;
      font-family: 'Inter', system-ui, sans-serif;
    }
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up {
      animation: fadeSlideUp 0.22s ease-out forwards;
    }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    @media print {
      body { background: #ffffff !important; }
      .no-print { display: none !important; }
      #printArea {
        display: block !important;
        position: static !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
      }
    }
  </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">

  <!-- ========================================================= -->
  <!-- WRAPPER UTAMA (TIDAK TAMPIL SAAT PRINT)                   -->
  <!-- ========================================================= -->
  <div id="appShell" class="no-print flex min-h-screen">

    <!-- Backdrop Sidebar Mobile -->
    <div id="sidebarBackdrop" class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs hidden lg:hidden"></div>

    <!-- ======================================================= -->
    <!-- SIDEBAR NAVIGASI                                        -->
    <!-- ======================================================= -->
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-[#005C3A] text-white flex flex-col shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out flex-shrink-0">
      <!-- Brand Header -->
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

      <!-- Menu Navigasi -->
      <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <p class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-wider text-emerald-200/70">Menu Utama</p>

        <button type="button" data-tab="dashboard" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
          <i data-lucide="layout-dashboard" class="w-4 h-4 flex-shrink-0"></i>
          <span>Dashboard</span>
        </button>

        <button type="button" data-tab="kegiatan" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
          <i data-lucide="calendar-check-2" class="w-4 h-4 flex-shrink-0"></i>
          <span>Manajemen Kegiatan</span>
        </button>

        <button type="button" data-tab="laporan" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
          <i data-lucide="clipboard-list" class="w-4 h-4 flex-shrink-0"></i>
          <span>Laporan Kehadiran</span>
        </button>

        <button type="button" data-tab="pegawai" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition">
          <i data-lucide="users" class="w-4 h-4 flex-shrink-0"></i>
          <span>Manajemen Pegawai</span>
        </button>
      </nav>

      <!-- Footer Sidebar + Logout -->
      <div class="p-3 border-t border-white/10 space-y-2">
        <div class="px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs">
          <p class="font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
          <p class="text-[10px] text-emerald-200/80 truncate">{{ auth()->user()->email ?? '' }}</p>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-red-500/20 hover:bg-red-500/35 text-red-100 text-xs font-semibold border border-red-400/20 transition">
            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
            <span>Keluar (Logout)</span>
          </button>
        </form>

        <p class="text-[10px] text-center text-emerald-200/60">&copy; 2026 Kemenag Kab. Nganjuk</p>
      </div>
    </aside>

    <!-- ======================================================= -->
    <!-- AREA KONTEN KANAN                                       -->
    <!-- ======================================================= -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- Top Header Bar -->
      <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" id="openSidebarBtn" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <div class="min-w-0">
            <h1 id="pageTitle" class="text-base sm:text-lg font-bold text-slate-800 truncate">Dashboard Ringkasan</h1>
            <p id="pageSubtitle" class="text-xs text-slate-500 truncate">Terhubung ke Database MySQL Laravel secara real-time</p>
          </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
          <button type="button" id="btnRefreshAll" title="Muat Ulang Data dari Server" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span class="hidden sm:inline">Refresh</span>
          </button>
          <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            MySQL Online
          </span>
        </div>
      </header>

      <!-- Main Content Views -->
      <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">

        <!-- ===================================================== -->
        <!-- VIEW 1: DASHBOARD RINGKASAN                           -->
        <!-- ===================================================== -->
        <section id="view-dashboard" class="tab-view space-y-6">
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-slate-500">Total Kegiatan</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                  <i data-lucide="calendar" class="w-4 h-4"></i>
                </span>
              </div>
              <p id="kpiTotalKegiatan" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
              <p class="text-[11px] text-slate-400 mt-0.5">Tersimpan di database</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-slate-500">Kegiatan Aktif</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                  <i data-lucide="radio" class="w-4 h-4"></i>
                </span>
              </div>
              <p id="kpiKegiatanAktif" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
              <p class="text-[11px] text-emerald-600 font-medium mt-0.5">Sedang berlangsung</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-slate-500">Total Pegawai</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                  <i data-lucide="users" class="w-4 h-4"></i>
                </span>
              </div>
              <p id="kpiTotalPegawai" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
              <p class="text-[11px] text-slate-400 mt-0.5">Master data NIP</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
              <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-slate-500">Total Kehadiran</span>
                <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                  <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </span>
              </div>
              <p id="kpiTotalAbsensi" class="text-2xl font-bold text-slate-800 tabular-nums">0</p>
              <p class="text-[11px] text-slate-400 mt-0.5">Akumulasi semua kegiatan</p>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-2">
                <div>
                  <h2 class="text-sm font-bold text-slate-800">Kegiatan Aktif &amp; Terjadwal</h2>
                  <p class="text-xs text-slate-500">Akses cepat QR Code, link absensi, dan laporan</p>
                </div>
                <button type="button" onclick="switchTab('kegiatan')" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua</button>
              </div>
              <div id="dashActiveList" class="divide-y divide-slate-100"></div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
              <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                  <h2 class="text-sm font-bold text-slate-800">Aktivitas Sesi Ini</h2>
                  <p class="text-xs text-slate-500">Riwayat perubahan admin</p>
                </div>
                <i data-lucide="activity" class="w-4 h-4 text-emerald-600"></i>
              </div>
              <div id="dashActivityLog" class="p-4 space-y-3 max-h-80 overflow-y-auto"></div>
            </div>
          </div>
        </section>

        <!-- ===================================================== -->
        <!-- VIEW 2: MANAJEMEN KEGIATAN                            -->
        <!-- ===================================================== -->
        <section id="view-kegiatan" class="tab-view hidden space-y-4">
          <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-1 flex-col sm:flex-row gap-2.5">
              <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" id="searchKegiatan" placeholder="Cari nama kegiatan, kode, atau lokasi..." class="w-full pl-9 pr-3.5 py-2 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
              </div>
              <select id="filterStatusKegiatan" class="px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500">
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

        <!-- ===================================================== -->
        <!-- VIEW 3: LAPORAN KEHADIRAN                             -->
        <!-- ===================================================== -->
        <section id="view-laporan" class="tab-view hidden space-y-4">
          <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
              <div class="flex-1 min-w-0">
                <label for="selectLaporanKegiatan" class="block text-xs font-semibold text-slate-500 mb-1">Pilih Kegiatan</label>
                <select id="selectLaporanKegiatan" class="w-full max-w-md px-3.5 py-2.5 text-sm font-semibold rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500"></select>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btnRefreshLaporan" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                  <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                  <span>Muat Ulang</span>
                </button>
                <button type="button" id="btnLaporanQr" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold transition">
                  <i data-lucide="qr-code" class="w-4 h-4"></i>
                  <span>QR Code</span>
                </button>
                <button type="button" id="btnExportLaporanXlsx" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition">
                  <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                  <span>Export Excel</span>
                </button>
                <button type="button" id="btnPrintLaporan" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                  <i data-lucide="printer" class="w-4 h-4"></i>
                  <span>Cetak Laporan</span>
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

          <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col sm:flex-row gap-2.5">
            <div class="relative flex-1">
              <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
              <input type="text" id="searchLaporan" placeholder="Cari NIP, Nama, atau Jabatan..." class="w-full pl-9 pr-3.5 py-2 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
            </div>
            <select id="filterLaporanStatus" class="px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white">
              <option value="ALL">Semua Status</option>
              <option value="HADIR">Sudah Absen</option>
              <option value="BELUM">Belum Absen</option>
            </select>
            <select id="filterLaporanSatker" class="px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white">
              <option value="ALL">Semua Satuan Kerja</option>
            </select>
          </div>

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

        <!-- ===================================================== -->
        <!-- VIEW 4: MANAJEMEN PEGAWAI + IMPOR/EKSPOR XLSX         -->
        <!-- ===================================================== -->
        <section id="view-pegawai" class="tab-view hidden space-y-4">
          <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
              <div class="flex flex-1 flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                  <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                  <input type="text" id="searchPegawai" placeholder="Cari NIP, Nama, Jabatan..." class="w-full pl-9 pr-3.5 py-2 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
                </div>
                <select id="filterSatkerPegawai" class="px-3.5 py-2 text-sm rounded-xl border border-slate-200 bg-white">
                  <option value="ALL">Semua Satuan Kerja</option>
                </select>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btnOpenImportXlsx" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold shadow-xs transition">
                  <i data-lucide="upload" class="w-4 h-4"></i>
                  <span>Impor XLSX</span>
                </button>
                <button type="button" id="btnExportPegawaiXlsx" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-emerald-600/60 text-emerald-700 hover:bg-emerald-50 text-xs sm:text-sm font-semibold transition">
                  <i data-lucide="download" class="w-4 h-4"></i>
                  <span>Export XLSX</span>
                </button>
                <button type="button" id="btnOpenAddPegawai" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-xs transition">
                  <i data-lucide="user-plus" class="w-4 h-4"></i>
                  <span>Tambah Pegawai</span>
                </button>
              </div>
            </div>

            <div id="bulkDeleteBar" class="hidden items-center justify-between px-3.5 py-2 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
              <span><strong id="selectedCountText">0</strong> pegawai dipilih</span>
              <button type="button" id="btnBulkDeletePegawai" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                <span>Hapus Terpilih</span>
              </button>
            </div>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-4 w-10">
                      <input type="checkbox" id="checkAllPegawai" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                    </th>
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

      </main>
    </div>
  </div>

  <!-- ========================================================= -->
  <!-- MODAL 1: TAMBAH / EDIT KEGIATAN (DENGAN PETA & OPSI)      -->
  <!-- ========================================================= -->
  <div id="kegiatanModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-3 sm:p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col overflow-hidden animate-fade-up">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 id="kegiatanModalTitle" class="text-base font-bold text-slate-800">Tambah Kegiatan Baru</h3>
        <button type="button" onclick="closeModal('kegiatanModal')" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="kegiatanForm" class="p-5 space-y-4 overflow-y-auto">
        <input type="hidden" id="kegId" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" id="kegNama" required placeholder="Contoh: Apel Pagi & Pembinaan Pegawai" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
          </div>

          <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Instruksi Singkat</label>
            <input type="text" id="kegKeterangan" placeholder="Silakan isi data kehadiran dengan benar" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
            <input type="date" id="kegTanggal" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
          </div>

          <div class="grid grid-cols-2 gap-2">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
              <input type="time" id="kegJamMulai" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Selesai <span class="text-red-500">*</span></label>
              <input type="time" id="kegJamSelesai" required class="w-full px-3 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lokasi <span class="text-red-500">*</span></label>
            <input type="text" id="kegLokasi" required placeholder="Alun-Alun Nganjuk" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
            <select id="kegStatus" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500">
              <option value="Aktif">Aktif</option>
              <option value="Terjadwal">Terjadwal</option>
              <option value="Selesai">Selesai</option>
            </select>
          </div>
        </div>

        <!-- Pengaturan Opsi Foto & Validasi GPS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
          <label for="kegAktifFoto" class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-50 cursor-pointer transition">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-slate-800 flex items-center gap-1.5">
                <i data-lucide="camera" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Wajib Foto Kehadiran</span>
              </p>
              <p class="text-[11px] text-slate-500 mt-0.5">Aktifkan selfie / upload foto bukti</p>
            </div>
            <div class="relative inline-flex items-center flex-shrink-0">
              <input type="checkbox" id="kegAktifFoto" checked class="sr-only peer" />
              <div class="w-10 h-5 bg-slate-300 rounded-full peer peer-checked:bg-emerald-600 transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5"></div>
            </div>
          </label>

          <label for="kegValidasiGps" class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-50 cursor-pointer transition">
            <div class="min-w-0">
              <p class="text-xs font-semibold text-slate-800 flex items-center gap-1.5">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Validasi Lokasi GPS</span>
              </p>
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
          <span>Validasi lokasi GPS dinonaktifkan. Peserta dapat mengisi absensi dari mana saja tanpa pengecekan radius peta.</span>
        </div>

        <div id="kegGpsSection" class="space-y-2.5 pt-1">
          <div class="flex items-center justify-between">
            <label class="text-xs font-semibold text-slate-700">Titik Lokasi GPS (Cari lokasi, klik peta, atau geser pin)</label>
            <span class="text-[11px] font-semibold text-emerald-700">Radius: <span id="kegRadiusLabel">100</span> m</span>
          </div>

          <div class="relative">
            <div class="flex gap-2">
              <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="adminMapSearchInput" placeholder="Ketik nama tempat atau paste koordinat (-7.6111, 111.9016)..." autocomplete="off" class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
              </div>
              <button type="button" id="adminMapSearchBtn" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition flex items-center gap-1.5 flex-shrink-0">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                <span>Cari</span>
              </button>
            </div>
            <div id="adminMapSearchResults" class="hidden absolute left-0 right-0 top-full mt-1 z-[500] bg-white rounded-xl border border-slate-200 shadow-lg max-h-52 overflow-y-auto divide-y divide-slate-100"></div>
          </div>

          <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
            <span class="text-slate-400 font-medium">Cepat:</span>
            <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200 transition" data-name="Alun-Alun Nganjuk" data-lat="-7.6051" data-lng="111.9035">Alun-Alun Nganjuk</button>
            <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200 transition" data-name="Kantor Kemenag Kab. Nganjuk" data-lat="-7.6042" data-lng="111.9012">Kemenag Nganjuk</button>
            <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200 transition" data-name="Gedung Wanita Nganjuk" data-lat="-7.6029" data-lng="111.9061">Gedung Wanita</button>
            <button type="button" class="quick-loc-btn px-2 py-0.5 rounded-md bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 border border-slate-200 transition" data-name="Pendopo Kab. Nganjuk" data-lat="-7.6041" data-lng="111.9037">Pendopo</button>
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
          <button type="button" onclick="closeModal('kegiatanModal')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold">Batal</button>
          <button type="submit" id="btnSubmitKegiatan" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-xs">Simpan Kegiatan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================= -->
  <!-- MODAL 2: QR CODE LINK KEGIATAN                            -->
  <!-- ========================================================= -->
  <div id="qrModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-up">
      <div class="bg-gradient-to-br from-[#007A4D] to-[#005C3A] text-white px-5 py-4 flex items-center justify-between">
        <div>
          <p class="text-[11px] text-emerald-100 uppercase tracking-wider font-semibold">QR Code Absensi</p>
          <h3 id="qrModalTitle" class="text-base font-bold leading-snug">Nama Kegiatan</h3>
        </div>
        <button type="button" onclick="closeModal('qrModal')" class="p-1.5 rounded-lg text-emerald-100 hover:bg-white/10">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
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

        <div class="grid grid-cols-2 gap-2.5 pt-1">
          <button type="button" id="btnQrDownloadPng" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition">
            <i data-lucide="download" class="w-4 h-4"></i>
            <span>Download Poster PNG</span>
          </button>
          <button type="button" id="btnQrPrint" class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak QR</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ========================================================= -->
  <!-- MODAL 3: DETAIL BUKTI KEHADIRAN                           -->
  <!-- ========================================================= -->
  <div id="detailAbsensiModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-up">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-slate-800">Detail Bukti Kehadiran</h3>
        <button type="button" onclick="closeModal('detailAbsensiModal')" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <div id="detailAbsensiBody" class="p-5 space-y-4 text-xs sm:text-sm"></div>
    </div>
  </div>

  <!-- ========================================================= -->
  <!-- MODAL 4: TAMBAH / EDIT PEGAWAI                            -->
  <!-- ========================================================= -->
  <div id="pegawaiModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-up">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 id="pegawaiModalTitle" class="text-base font-bold text-slate-800">Tambah Pegawai</h3>
        <button type="button" onclick="closeModal('pegawaiModal')" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="pegawaiForm" class="p-5 space-y-3.5">
        <input type="hidden" id="pegId" />
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">NIP (18 Digit) <span class="text-red-500">*</span></label>
          <input type="text" id="pegNip" maxlength="18" required placeholder="199806082025051008" class="w-full px-3.5 py-2 text-sm font-mono rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
          <input type="text" id="pegNama" required placeholder="Nama lengkap & gelar" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
          <input type="text" id="pegJabatan" required placeholder="Contoh: Pranata Komputer Ahli Pertama" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan Kerja <span class="text-red-500">*</span></label>
          <input type="text" id="pegSatker" required placeholder="Contoh: Seksi Pendidikan Madrasah" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500" />
        </div>
        <div class="pt-2 flex justify-end gap-2">
          <button type="button" onclick="closeModal('pegawaiModal')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</button>
          <button type="submit" id="btnSubmitPegawai" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================= -->
  <!-- MODAL 5: IMPOR PEGAWAI XLSX                               -->
  <!-- ========================================================= -->
  <div id="importModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden animate-fade-up">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
          <h3 class="text-base font-bold text-slate-800">Impor Data Pegawai (.xlsx)</h3>
          <p class="text-xs text-slate-500">Kolom wajib: <span class="font-mono font-semibold text-slate-700">NIP, Nama, Jabatan, Satuan Kerja</span></p>
        </div>
        <button type="button" onclick="closeModal('importModal')" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <div class="p-5 space-y-4 overflow-y-auto">
        <div class="flex flex-wrap items-center justify-between gap-2 bg-emerald-50/70 border border-emerald-200/80 rounded-xl px-4 py-3 text-xs">
          <span class="text-emerald-900">Belum punya format file? Unduh template resmi terlebih dahulu.</span>
          <button type="button" id="btnDownloadTemplateXlsx" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
            <i data-lucide="file-down" class="w-3.5 h-3.5"></i>
            <span>Download Template XLSX</span>
          </button>
        </div>

        <label id="xlsxDropzone" for="xlsxFileInput" class="flex flex-col items-center justify-center border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-2xl p-6 text-center cursor-pointer bg-slate-50/60 transition">
          <input type="file" id="xlsxFileInput" accept=".xlsx,.xls,.csv" class="hidden" />
          <div class="w-11 h-11 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-2">
            <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
          </div>
          <p class="text-sm font-semibold text-slate-700">Klik untuk pilih file atau seret file .xlsx ke sini</p>
          <p class="text-xs text-slate-400 mt-1">Mendukung format Excel (.xlsx, .xls)</p>
        </label>

        <div class="flex items-center justify-between gap-3 text-xs bg-slate-50 px-3.5 py-2.5 rounded-xl border border-slate-200">
          <span class="font-semibold text-slate-700">Jika NIP sudah terdaftar:</span>
          <div class="flex items-center gap-4">
            <label class="inline-flex items-center gap-1.5 cursor-pointer">
              <input type="radio" name="dupMode" value="update" checked class="accent-emerald-600" />
              <span>Perbarui data</span>
            </label>
            <label class="inline-flex items-center gap-1.5 cursor-pointer">
              <input type="radio" name="dupMode" value="skip" class="accent-emerald-600" />
              <span>Lewati</span>
            </label>
          </div>
        </div>

        <div id="importPreviewWrap" class="hidden space-y-2">
          <div class="flex items-center justify-between text-xs">
            <span id="importSummaryText" class="font-semibold text-slate-700"></span>
          </div>
          <div class="max-h-52 overflow-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left text-xs border-collapse">
              <thead class="bg-slate-50 sticky top-0 border-b border-slate-200 text-slate-500">
                <tr>
                  <th class="py-2 px-3">NIP</th>
                  <th class="py-2 px-3">Nama</th>
                  <th class="py-2 px-3">Jabatan</th>
                  <th class="py-2 px-3">Satuan Kerja</th>
                  <th class="py-2 px-3">Validasi</th>
                </tr>
              </thead>
              <tbody id="importPreviewBody" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </div>

        <div class="pt-2 border-t border-slate-100 flex justify-end gap-2">
          <button type="button" onclick="closeModal('importModal')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Batal</button>
          <button type="button" id="btnConfirmImport" disabled class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-sm font-semibold">Impor ke Database</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ========================================================= -->
  <!-- MODAL 6: KONFIRMASI HAPUS                                 -->
  <!-- ========================================================= -->
  <div id="confirmModal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-5 space-y-4 animate-fade-up">
      <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
          <i data-lucide="alert-triangle" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 id="confirmTitle" class="text-base font-bold text-slate-800">Konfirmasi</h3>
          <p id="confirmMessage" class="text-xs text-slate-600 mt-1"></p>
        </div>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" id="confirmCancelBtn" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">Batal</button>
        <button type="button" id="confirmOkBtn" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">Ya, Hapus</button>
      </div>
    </div>
  </div>

  <!-- TOAST -->
  <div id="toastContainer" class="no-print fixed bottom-4 right-4 z-50 hidden max-w-sm">
    <div id="toastBox" class="px-4 py-3 rounded-xl shadow-lg text-xs sm:text-sm font-semibold text-white bg-slate-900 animate-fade-up"></div>
  </div>

  <!-- AREA CETAK RESMI -->
  <div id="printArea" class="hidden p-8 bg-white text-slate-900"></div>

  <!-- ========================================================= -->
  <!-- JAVASCRIPT LOGIC (TERHUBUNG PENUH KE API LARAVEL MYSQL)   -->
  <!-- ========================================================= -->
  <script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const ABSEN_BASE_URL = @json(url('/absen'));

    /**
     * Helper API Fetch dengan CSRF Token & penanganan error otomatis.
     */
    async function apiFetch(url, options = {}) {
      const res = await fetch(url, {
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN,
          ...(options.headers || {})
        },
        ...options
      });

      if (res.status === 401 || res.status === 419) {
        window.location.href = @json(route('login'));
        throw new Error('Sesi berakhir, silakan login ulang.');
      }

      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
        throw new Error(firstErr || data.message || `Error HTTP ${res.status}`);
      }
      return data;
    }

    // =========================================================
    // 1. STATE APLIKASI
    // =========================================================
    let kegiatanList = [];
    let pegawaiList = [];
    let currentLaporanData = null; // { kegiatan, kpi, rows }
    let activityLogs = [{ time: 'Baru saja', text: 'Terhubung ke database MySQL Laravel.' }];
    let currentTab = 'dashboard';
    let selectedLaporanKegiatanId = null;
    let selectedPegawaiNips = new Set();
    let parsedImportRows = [];
    let currentQrKegiatan = null;

    function addLog(text) {
      const now = new Date();
      const pad = (n) => String(n).padStart(2, '0');
      activityLogs.unshift({ time: `${pad(now.getHours())}:${pad(now.getMinutes())} WIB`, text });
      activityLogs = activityLogs.slice(0, 20);
    }

    // =========================================================
    // 2. UTILITAS UI
    // =========================================================
    function refreshIcons() {
      try {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
          window.lucide.createIcons();
        }
      } catch (e) {}
    }

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function formatDateId(dateStr) {
      if (!dateStr) return '-';
      const clean = String(dateStr).slice(0, 10);
      const parts = clean.split('-');
      return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : clean;
    }

    function formatTimeHHMM(timeStr) {
      return String(timeStr || '').slice(0, 5);
    }

    function getStatusBadgeClass(status) {
      if (status === 'Aktif') return 'bg-emerald-50 text-emerald-700 border-emerald-200';
      if (status === 'Terjadwal') return 'bg-blue-50 text-blue-700 border-blue-200';
      return 'bg-slate-100 text-slate-600 border-slate-200';
    }

    function getKegiatanUrl(kegiatan) {
      return `${ABSEN_BASE_URL}/${encodeURIComponent(kegiatan.kode_kegiatan)}`;
    }

    let toastTimer = null;
    function showToast(msg, type = 'info') {
      const container = document.getElementById('toastContainer');
      const box = document.getElementById('toastBox');
      box.textContent = msg;
      box.className = 'px-4 py-3 rounded-xl shadow-lg text-xs sm:text-sm font-semibold text-white animate-fade-up ';
      if (type === 'success') box.className += 'bg-emerald-700';
      else if (type === 'error') box.className += 'bg-red-600';
      else box.className += 'bg-slate-800';

      container.classList.remove('hidden');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => container.classList.add('hidden'), 3200);
    }

    function openModal(id) {
      const el = document.getElementById(id);
      el.classList.remove('hidden');
      el.classList.add('flex');
    }

    function closeModal(id) {
      const el = document.getElementById(id);
      el.classList.add('hidden');
      el.classList.remove('flex');
    }

    let confirmCallback = null;
    function showConfirm(title, message, onConfirm) {
      document.getElementById('confirmTitle').textContent = title;
      document.getElementById('confirmMessage').textContent = message;
      confirmCallback = onConfirm;
      openModal('confirmModal');
      refreshIcons();
    }

    document.getElementById('confirmCancelBtn').addEventListener('click', () => {
      confirmCallback = null;
      closeModal('confirmModal');
    });

    document.getElementById('confirmOkBtn').addEventListener('click', async () => {
      const cb = confirmCallback;
      confirmCallback = null;
      closeModal('confirmModal');
      if (typeof cb === 'function') await cb();
    });

    function copyTextFallback(text) {
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(
          () => showToast('Link absensi berhasil disalin', 'success'),
          () => fallbackTextareaCopy(text)
        );
      } else {
        fallbackTextareaCopy(text);
      }
    }

    function fallbackTextareaCopy(text) {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try {
        document.execCommand('copy');
        showToast('Link absensi berhasil disalin', 'success');
      } catch (e) {
        showToast('Gagal menyalin link', 'error');
      }
      document.body.removeChild(ta);
    }

    // =========================================================
    // 3. LOAD DATA DARI MYSQL LARAVEL
    // =========================================================
    async function loadAllData() {
      try {
        const [kegRes, pegRes] = await Promise.all([
          apiFetch('/admin/api/kegiatan'),
          apiFetch('/admin/api/pegawai')
        ]);

        kegiatanList = Array.isArray(kegRes.data) ? kegRes.data : [];
        pegawaiList = Array.isArray(pegRes.data) ? pegRes.data : [];

        if (kegiatanList.length > 0 && !kegiatanList.some((k) => Number(k.id) === Number(selectedLaporanKegiatanId))) {
          selectedLaporanKegiatanId = kegiatanList[0].id;
        } else if (kegiatanList.length === 0) {
          selectedLaporanKegiatanId = null;
        }

        populateSatkerFilters();
        renderDashboard();
        renderKegiatan();
        renderPegawai();
        populateLaporanSelect();

        if (currentTab === 'laporan' && selectedLaporanKegiatanId) {
          await loadLaporanData(selectedLaporanKegiatanId);
        }

        refreshIcons();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    async function loadLaporanData(kegiatanId) {
      if (!kegiatanId) {
        currentLaporanData = null;
        renderLaporanTable();
        return;
      }
      try {
        const res = await apiFetch(`/admin/api/laporan/${kegiatanId}`);
        currentLaporanData = res;
        renderLaporanTable();
        refreshIcons();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    document.getElementById('btnRefreshAll').addEventListener('click', async () => {
      await loadAllData();
      showToast('Data berhasil diperbarui dari database', 'success');
    });

    // =========================================================
    // 4. NAVIGASI TAB & SIDEBAR MOBILE
    // =========================================================
    const TAB_META = {
      dashboard: { title: 'Dashboard Ringkasan', subtitle: 'Terhubung ke Database MySQL Laravel secara real-time' },
      kegiatan: { title: 'Manajemen Kegiatan', subtitle: 'Kelola jadwal, lokasi GPS, radius, opsi foto, dan QR Code kegiatan' },
      laporan: { title: 'Laporan Kehadiran', subtitle: 'Pantau kehadiran pegawai, bukti foto/TTD asli, cetak resmi, dan export Excel' },
      pegawai: { title: 'Manajemen Pegawai', subtitle: 'Kelola master data NIP pegawai serta impor/ekspor file Excel (.xlsx)' }
    };

    async function switchTab(tab) {
      currentTab = tab;
      document.querySelectorAll('.tab-view').forEach((v) => v.classList.add('hidden'));
      document.getElementById(`view-${tab}`).classList.remove('hidden');

      document.querySelectorAll('.nav-btn').forEach((btn) => {
        const active = btn.dataset.tab === tab;
        btn.className = `nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition ${
          active ? 'bg-white text-emerald-800 shadow-xs font-semibold' : 'text-emerald-100 hover:bg-white/10'
        }`;
      });

      document.getElementById('pageTitle').textContent = TAB_META[tab].title;
      document.getElementById('pageSubtitle').textContent = TAB_META[tab].subtitle;
      closeMobileSidebar();

      if (tab === 'laporan' && selectedLaporanKegiatanId) {
        await loadLaporanData(selectedLaporanKegiatanId);
      }
      refreshIcons();
    }

    function openMobileSidebar() {
      document.getElementById('sidebar').classList.remove('-translate-x-full');
      document.getElementById('sidebarBackdrop').classList.remove('hidden');
    }

    function closeMobileSidebar() {
      document.getElementById('sidebar').classList.add('-translate-x-full');
      document.getElementById('sidebarBackdrop').classList.add('hidden');
    }

    document.getElementById('openSidebarBtn').addEventListener('click', openMobileSidebar);
    document.getElementById('closeSidebarBtn').addEventListener('click', closeMobileSidebar);
    document.getElementById('sidebarBackdrop').addEventListener('click', closeMobileSidebar);
    document.querySelectorAll('.nav-btn').forEach((btn) => {
      btn.addEventListener('click', () => switchTab(btn.dataset.tab));
    });

    // =========================================================
    // 5. RENDER DASHBOARD
    // =========================================================
    function renderDashboard() {
      const totalAbsensi = kegiatanList.reduce((acc, k) => acc + (Number(k.absensis_count) || 0), 0);
      document.getElementById('kpiTotalKegiatan').textContent = kegiatanList.length;
      document.getElementById('kpiKegiatanAktif').textContent = kegiatanList.filter((k) => k.status === 'Aktif').length;
      document.getElementById('kpiTotalPegawai').textContent = pegawaiList.length;
      document.getElementById('kpiTotalAbsensi').textContent = totalAbsensi;

      const activeListEl = document.getElementById('dashActiveList');
      const relevant = kegiatanList.filter((k) => k.status === 'Aktif' || k.status === 'Terjadwal');
      if (relevant.length === 0) {
        activeListEl.innerHTML = `<div class="p-6 text-center text-xs text-slate-400">Belum ada kegiatan aktif atau terjadwal.</div>`;
      } else {
        activeListEl.innerHTML = relevant.map((k) => `
          <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 transition">
            <div class="min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <p class="font-semibold text-sm text-slate-800 truncate">${escapeHtml(k.nama)}</p>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border ${getStatusBadgeClass(k.status)}">${escapeHtml(k.status)}</span>
              </div>
              <p class="text-xs text-slate-500 mt-1">${formatDateId(k.tanggal)} • ${formatTimeHHMM(k.jam_mulai)}-${formatTimeHHMM(k.jam_selesai)} WIB • ${escapeHtml(k.lokasi)}</p>
              <p class="text-[11px] text-emerald-700 font-medium mt-0.5">${Number(k.absensis_count) || 0} / ${pegawaiList.length} pegawai sudah absen</p>
            </div>
            <div class="flex items-center gap-1.5 flex-shrink-0">
              <button type="button" onclick="openQrModal(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold">QR Code</button>
              <button type="button" onclick="copyKegiatanLink(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Salin Link</button>
              <button type="button" onclick="openLaporanForKegiatan(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold">Laporan</button>
            </div>
          </div>
        `).join('');
      }

      const logEl = document.getElementById('dashActivityLog');
      logEl.innerHTML = activityLogs.map((l) => `
        <div class="flex items-start gap-2.5 text-xs">
          <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 flex-shrink-0"></span>
          <div class="min-w-0">
            <p class="text-slate-700 leading-snug">${escapeHtml(l.text)}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">${escapeHtml(l.time)}</p>
          </div>
        </div>
      `).join('');
    }

    // =========================================================
    // 6. MANAJEMEN KEGIATAN + PETA LEAFLET + PENCARIAN LOKASI
    // =========================================================
    let adminMap = null, adminMarker = null, adminCircle = null, adminStreetLayer = null, adminSatLayer = null;

    function initAdminMap(lat, lng, radius) {
      setTimeout(() => {
        if (!adminMap) {
          adminMap = L.map('adminMap', { center: [lat, lng], zoom: 16 });
          adminStreetLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 19
          });
          const esriImg = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri',
            maxZoom: 19
          });
          const labels = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Labels &copy; Esri',
            maxZoom: 19
          });
          adminSatLayer = L.layerGroup([esriImg, labels]);
          adminStreetLayer.addTo(adminMap);

          adminMarker = L.marker([lat, lng], { draggable: true }).addTo(adminMap);
          adminCircle = L.circle([lat, lng], {
            color: '#059669', weight: 2, dashArray: '5, 5', fillColor: '#10b981', fillOpacity: 0.15, radius
          }).addTo(adminMap);

          adminMarker.on('dragend', () => {
            const pos = adminMarker.getLatLng();
            updateAdminMapCoords(pos.lat, pos.lng);
          });

          adminMap.on('click', (e) => updateAdminMapCoords(e.latlng.lat, e.latlng.lng));

          document.getElementById('adminMapStreetBtn').addEventListener('click', () => {
            if (adminMap.hasLayer(adminSatLayer)) adminMap.removeLayer(adminSatLayer);
            if (!adminMap.hasLayer(adminStreetLayer)) adminStreetLayer.addTo(adminMap);
            document.getElementById('adminMapStreetBtn').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-md bg-emerald-600 text-white';
            document.getElementById('adminMapSatBtn').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-md text-slate-600 hover:bg-slate-100';
          });

          document.getElementById('adminMapSatBtn').addEventListener('click', () => {
            if (adminMap.hasLayer(adminStreetLayer)) adminMap.removeLayer(adminStreetLayer);
            if (!adminMap.hasLayer(adminSatLayer)) adminSatLayer.addTo(adminMap);
            document.getElementById('adminMapSatBtn').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-md bg-emerald-600 text-white';
            document.getElementById('adminMapStreetBtn').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-md text-slate-600 hover:bg-slate-100';
          });
        } else {
          adminMap.setView([lat, lng], 16);
          adminMarker.setLatLng([lat, lng]);
          adminCircle.setLatLng([lat, lng]);
          adminCircle.setRadius(radius);
        }
        adminMap.invalidateSize();
      }, 180);
    }

    function updateAdminMapCoords(lat, lng) {
      document.getElementById('kegLat').value = Number(lat).toFixed(6);
      document.getElementById('kegLng').value = Number(lng).toFixed(6);
      if (adminMarker) adminMarker.setLatLng([lat, lng]);
      if (adminCircle) adminCircle.setLatLng([lat, lng]);
    }

    function syncManualCoords() {
      const lat = parseFloat(document.getElementById('kegLat').value);
      const lng = parseFloat(document.getElementById('kegLng').value);
      if (!isNaN(lat) && !isNaN(lng) && adminMap) {
        adminMarker.setLatLng([lat, lng]);
        adminCircle.setLatLng([lat, lng]);
        adminMap.panTo([lat, lng]);
      }
    }

    document.getElementById('kegLat').addEventListener('change', syncManualCoords);
    document.getElementById('kegLng').addEventListener('change', syncManualCoords);
    document.getElementById('kegRadius').addEventListener('input', (e) => {
      const r = parseInt(e.target.value, 10) || 100;
      document.getElementById('kegRadiusLabel').textContent = r;
      if (adminCircle) adminCircle.setRadius(r);
    });

    // Pencarian Lokasi (Photon + Nominatim)
    const mapSearchInput = document.getElementById('adminMapSearchInput');
    const mapSearchBtn = document.getElementById('adminMapSearchBtn');
    const mapSearchResults = document.getElementById('adminMapSearchResults');

    function hideMapSearchResults() {
      mapSearchResults.classList.add('hidden');
      mapSearchResults.innerHTML = '';
    }

    function applySelectedLocation(name, lat, lng) {
      const numLat = parseFloat(lat);
      const numLng = parseFloat(lng);
      if (isNaN(numLat) || isNaN(numLng)) return;
      updateAdminMapCoords(numLat, numLng);
      if (adminMap) adminMap.setView([numLat, numLng], 17, { animate: true });
      if (name) {
        document.getElementById('kegLokasi').value = name;
        mapSearchInput.value = name;
      }
      hideMapSearchResults();
      showToast(`Lokasi diatur ke ${name || 'titik terpilih'}`, 'success');
    }

    /**
     * Deteksi otomatis koordinat "lat, lng" (contoh: -7.611145308428968, 111.901695728469)
     * maupun koordinat dari URL Google Maps (@lat,lng atau ?q=lat,lng).
     */
    function parseCoordinatesInput(text) {
      const str = String(text || '').trim();
      const directMatch = str.match(/^(-?\d{1,2}\.\d+)\s*[,;\s]\s*(-?\d{1,3}\.\d+)$/);
      if (directMatch) {
        const lat = parseFloat(directMatch[1]);
        const lng = parseFloat(directMatch[2]);
        if (lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
          return { lat, lng };
        }
      }
      const urlMatch = str.match(/(?:@|[?&]q=)(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/);
      if (urlMatch) {
        const lat = parseFloat(urlMatch[1]);
        const lng = parseFloat(urlMatch[2]);
        if (lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
          return { lat, lng };
        }
      }
      return null;
    }

    function applyParsedCoordinates(coords, showFeedback = true) {
      updateAdminMapCoords(coords.lat, coords.lng);
      if (adminMap) adminMap.setView([coords.lat, coords.lng], 17, { animate: true });
      hideMapSearchResults();
      if (showFeedback) {
        showToast(`Koordinat otomatis terisi (${coords.lat.toFixed(6)}, ${coords.lng.toFixed(6)})`, 'success');
      }
    }

    async function searchLocationByName() {
      const query = mapSearchInput.value.trim();
      if (!query) {
        showToast('Ketik nama lokasi atau koordinat terlebih dahulu', 'error');
        return;
      }

      // Jika input berupa koordinat (misal: -7.611145308428968, 111.901695728469), langsung isi lat & lng
      const parsedCoords = parseCoordinatesInput(query);
      if (parsedCoords) {
        applyParsedCoordinates(parsedCoords, true);
        return;
      }

      mapSearchResults.innerHTML = `<div class="p-3 text-xs text-slate-500 text-center">Mencari "${escapeHtml(query)}"...</div>`;
      mapSearchResults.classList.remove('hidden');

      let places = [];
      try {
        const res = await fetch(`https://photon.komoot.io/api/?q=${encodeURIComponent(query)}&limit=6&lat=-7.6051&lon=111.9035`);
        if (res.ok) {
          const data = await res.json();
          if (Array.isArray(data.features)) {
            places = data.features.map((f) => {
              const p = f.properties || {};
              return {
                name: p.name || p.street || p.city || query,
                detail: [p.street, p.district, p.city || p.county, p.state].filter(Boolean).join(', ') || 'Indonesia',
                lat: f.geometry.coordinates[1],
                lng: f.geometry.coordinates[0]
              };
            });
          }
        }
      } catch (e) {}

      if (places.length === 0) {
        try {
          const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id&limit=5`);
          if (res.ok) {
            const data = await res.json();
            if (Array.isArray(data)) {
              places = data.map((item) => {
                const parts = String(item.display_name || '').split(',');
                return {
                  name: parts[0]?.trim() || query,
                  detail: parts.slice(1, 4).join(',').trim() || item.display_name,
                  lat: parseFloat(item.lat),
                  lng: parseFloat(item.lon)
                };
              });
            }
          }
        } catch (e) {}
      }

      if (places.length === 0) {
        mapSearchResults.innerHTML = `<div class="p-3 text-xs text-slate-500 text-center">Lokasi tidak ditemukan. Klik langsung pada peta untuk menentukan titik.</div>`;
        return;
      }

      mapSearchResults.innerHTML = places.map((p, idx) => `
        <button type="button" data-idx="${idx}" class="map-search-item w-full text-left px-3.5 py-2.5 hover:bg-emerald-50 transition flex items-start gap-2.5">
          <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5 text-[10px]">📍</span>
          <span class="min-w-0">
            <span class="block text-xs font-semibold text-slate-800 truncate">${escapeHtml(p.name)}</span>
            <span class="block text-[11px] text-slate-500 truncate">${escapeHtml(p.detail)}</span>
          </span>
        </button>
      `).join('');

      mapSearchResults.querySelectorAll('.map-search-item').forEach((btn) => {
        btn.addEventListener('click', () => {
          const picked = places[Number(btn.dataset.idx)];
          if (picked) applySelectedLocation(picked.name, picked.lat, picked.lng);
        });
      });
    }

    mapSearchBtn.addEventListener('click', searchLocationByName);
    mapSearchInput.addEventListener('input', () => {
      const parsedCoords = parseCoordinatesInput(mapSearchInput.value);
      if (parsedCoords) {
        applyParsedCoordinates(parsedCoords, true);
      }
    });
    mapSearchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') { e.preventDefault(); searchLocationByName(); }
    });
    document.addEventListener('click', (e) => {
      if (!mapSearchResults.contains(e.target) && e.target !== mapSearchInput && e.target !== mapSearchBtn) {
        hideMapSearchResults();
      }
    });
    document.querySelectorAll('.quick-loc-btn').forEach((btn) => {
      btn.addEventListener('click', () => applySelectedLocation(btn.dataset.name, btn.dataset.lat, btn.dataset.lng));
    });

    function updateGpsSectionVisibility() {
      const isGpsOn = document.getElementById('kegValidasiGps').checked;
      const gpsSection = document.getElementById('kegGpsSection');
      const gpsNote = document.getElementById('kegGpsDisabledNote');
      document.getElementById('kegLat').required = isGpsOn;
      document.getElementById('kegLng').required = isGpsOn;

      if (isGpsOn) {
        gpsSection.classList.remove('hidden');
        gpsNote.classList.add('hidden');
        gpsNote.classList.remove('flex');
        if (adminMap) setTimeout(() => adminMap.invalidateSize(), 150);
      } else {
        gpsSection.classList.add('hidden');
        gpsNote.classList.remove('hidden');
        gpsNote.classList.add('flex');
      }
    }
    document.getElementById('kegValidasiGps').addEventListener('change', updateGpsSectionVisibility);

    function renderKegiatan() {
      const q = document.getElementById('searchKegiatan').value.trim().toLowerCase();
      const statusFilter = document.getElementById('filterStatusKegiatan').value;

      const filtered = kegiatanList.filter((k) => {
        const matchQ = !q || k.nama.toLowerCase().includes(q) || k.lokasi.toLowerCase().includes(q) || k.kode_kegiatan.toLowerCase().includes(q);
        const matchS = statusFilter === 'ALL' || k.status === statusFilter;
        return matchQ && matchS;
      });

      const tbody = document.getElementById('kegiatanTableBody');
      const cardList = document.getElementById('kegiatanCardList');

      if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="py-10 text-center text-xs text-slate-400">Belum ada kegiatan yang sesuai filter.</td></tr>`;
        cardList.innerHTML = `<div class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-xs text-slate-400">Belum ada kegiatan yang sesuai filter.</div>`;
        return;
      }

      tbody.innerHTML = filtered.map((k) => {
        const fotoOn = Boolean(k.aktif_foto);
        const gpsOn = Boolean(k.validasi_gps);
        return `
          <tr class="hover:bg-slate-50/70 transition">
            <td class="py-3.5 px-5">
              <div class="flex items-center gap-2">
                <p class="font-semibold text-slate-800">${escapeHtml(k.nama)}</p>
                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">${escapeHtml(k.kode_kegiatan)}</span>
              </div>
              <p class="text-xs text-slate-500 truncate max-w-xs">${escapeHtml(k.keterangan || '-')}</p>
              <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                <button type="button" onclick="toggleKegiatanOption(${k.id}, 'aktif_foto')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold border transition ${fotoOn ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200'}">
                  <i data-lucide="${fotoOn ? 'camera' : 'camera-off'}" class="w-3 h-3"></i>
                  <span>Foto: ${fotoOn ? 'Aktif' : 'Nonaktif'}</span>
                </button>
                <button type="button" onclick="toggleKegiatanOption(${k.id}, 'validasi_gps')" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold border transition ${gpsOn ? 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200'}">
                  <i data-lucide="${gpsOn ? 'map-pin' : 'map-pin-off'}" class="w-3 h-3"></i>
                  <span>GPS: ${gpsOn ? 'Aktif' : 'Nonaktif'}</span>
                </button>
              </div>
            </td>
            <td class="py-3.5 px-4 whitespace-nowrap text-xs text-slate-600">
              <p class="font-semibold text-slate-700">${formatDateId(k.tanggal)}</p>
              <p>${formatTimeHHMM(k.jam_mulai)} - ${formatTimeHHMM(k.jam_selesai)} WIB</p>
            </td>
            <td class="py-3.5 px-4 text-xs text-slate-600">
              <p class="font-medium text-slate-700">${escapeHtml(k.lokasi)}</p>
              <p class="text-[11px] text-slate-400 font-mono">${gpsOn ? `${Number(k.lat).toFixed(4)}, ${Number(k.lng).toFixed(4)} • ${k.radius}m` : 'Validasi GPS nonaktif'}</p>
            </td>
            <td class="py-3.5 px-4">
              <button type="button" onclick="toggleKegiatanStatus(${k.id})" title="Klik untuk ganti status" class="px-2.5 py-1 rounded-full text-xs font-semibold border ${getStatusBadgeClass(k.status)} hover:opacity-85 transition">
                ${escapeHtml(k.status)}
              </button>
            </td>
            <td class="py-3.5 px-5 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1">
                <button type="button" onclick="openQrModal(${k.id})" title="QR Code" class="p-2 rounded-lg text-emerald-700 hover:bg-emerald-50 transition"><i data-lucide="qr-code" class="w-4 h-4"></i></button>
                <button type="button" onclick="openLaporanForKegiatan(${k.id})" title="Laporan" class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition"><i data-lucide="clipboard-check" class="w-4 h-4"></i></button>
                <button type="button" onclick="copyKegiatanLink(${k.id})" title="Salin Link" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition"><i data-lucide="link" class="w-4 h-4"></i></button>
                <button type="button" onclick="openEditKegiatan(${k.id})" title="Edit" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                <button type="button" onclick="deleteKegiatan(${k.id})" title="Hapus" class="p-2 rounded-lg text-red-600 hover:bg-red-50 transition"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </td>
          </tr>
        `;
      }).join('');

      cardList.innerHTML = filtered.map((k) => {
        const fotoOn = Boolean(k.aktif_foto);
        const gpsOn = Boolean(k.validasi_gps);
        return `
          <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
            <div class="flex items-start justify-between gap-2">
              <div>
                <p class="font-bold text-slate-800 text-sm">${escapeHtml(k.nama)}</p>
                <p class="text-xs text-slate-500 mt-0.5">${formatDateId(k.tanggal)} • ${formatTimeHHMM(k.jam_mulai)}-${formatTimeHHMM(k.jam_selesai)} WIB</p>
              </div>
              <button type="button" onclick="toggleKegiatanStatus(${k.id})" class="px-2.5 py-1 rounded-full text-[11px] font-semibold border ${getStatusBadgeClass(k.status)}">${escapeHtml(k.status)}</button>
            </div>
            <div class="text-xs text-slate-600 flex items-center gap-1.5">
              <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-600"></i>
              <span>${escapeHtml(k.lokasi)} ${gpsOn ? `(Radius ${k.radius}m)` : '(GPS Nonaktif)'}</span>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
              <button type="button" onclick="toggleKegiatanOption(${k.id}, 'aktif_foto')" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold border ${fotoOn ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200'}">Foto: ${fotoOn ? 'Aktif' : 'Nonaktif'}</button>
              <button type="button" onclick="toggleKegiatanOption(${k.id}, 'validasi_gps')" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold border ${gpsOn ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-slate-500 border-slate-200'}">GPS: ${gpsOn ? 'Aktif' : 'Nonaktif'}</button>
            </div>
            <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-end gap-1.5">
              <button type="button" onclick="openQrModal(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold">QR Code</button>
              <button type="button" onclick="openLaporanForKegiatan(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">Laporan</button>
              <button type="button" onclick="copyKegiatanLink(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">Link</button>
              <button type="button" onclick="openEditKegiatan(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">Edit</button>
              <button type="button" onclick="deleteKegiatan(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold">Hapus</button>
            </div>
          </div>
        `;
      }).join('');
      refreshIcons();
    }

    document.getElementById('searchKegiatan').addEventListener('input', renderKegiatan);
    document.getElementById('filterStatusKegiatan').addEventListener('change', renderKegiatan);

    document.getElementById('btnOpenAddKegiatan').addEventListener('click', () => {
      document.getElementById('kegiatanModalTitle').textContent = 'Tambah Kegiatan Baru';
      document.getElementById('kegId').value = '';
      document.getElementById('kegNama').value = '';
      document.getElementById('kegKeterangan').value = 'Silakan isi data kehadiran dengan benar';
      document.getElementById('kegTanggal').value = new Date().toISOString().slice(0, 10);
      document.getElementById('kegJamMulai').value = '07:30';
      document.getElementById('kegJamSelesai').value = '16:00';
      document.getElementById('kegLokasi').value = 'Alun-Alun Nganjuk';
      document.getElementById('kegStatus').value = 'Aktif';
      document.getElementById('kegAktifFoto').checked = true;
      document.getElementById('kegValidasiGps').checked = true;
      document.getElementById('kegLat').value = '-7.605100';
      document.getElementById('kegLng').value = '111.903500';
      document.getElementById('kegRadius').value = 100;
      document.getElementById('kegRadiusLabel').textContent = '100';
      mapSearchInput.value = '';
      hideMapSearchResults();
      openModal('kegiatanModal');
      updateGpsSectionVisibility();
      initAdminMap(-7.6051, 111.9035, 100);
      refreshIcons();
    });

    function openEditKegiatan(id) {
      const k = kegiatanList.find((item) => Number(item.id) === Number(id));
      if (!k) return;
      document.getElementById('kegiatanModalTitle').textContent = 'Edit Kegiatan';
      document.getElementById('kegId').value = k.id;
      document.getElementById('kegNama').value = k.nama;
      document.getElementById('kegKeterangan').value = k.keterangan || '';
      document.getElementById('kegTanggal').value = String(k.tanggal).slice(0, 10);
      document.getElementById('kegJamMulai').value = formatTimeHHMM(k.jam_mulai);
      document.getElementById('kegJamSelesai').value = formatTimeHHMM(k.jam_selesai);
      document.getElementById('kegLokasi').value = k.lokasi;
      document.getElementById('kegStatus').value = k.status;
      document.getElementById('kegAktifFoto').checked = Boolean(k.aktif_foto);
      document.getElementById('kegValidasiGps').checked = Boolean(k.validasi_gps);
      document.getElementById('kegLat').value = Number(k.lat).toFixed(6);
      document.getElementById('kegLng').value = Number(k.lng).toFixed(6);
      document.getElementById('kegRadius').value = k.radius;
      document.getElementById('kegRadiusLabel').textContent = k.radius;
      mapSearchInput.value = '';
      hideMapSearchResults();
      openModal('kegiatanModal');
      updateGpsSectionVisibility();
      initAdminMap(Number(k.lat), Number(k.lng), Number(k.radius));
      refreshIcons();
    }

    document.getElementById('kegiatanForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const id = document.getElementById('kegId').value;
      const btn = document.getElementById('btnSubmitKegiatan');
      btn.disabled = true;

      const payload = {
        nama: document.getElementById('kegNama').value.trim(),
        keterangan: document.getElementById('kegKeterangan').value.trim(),
        tanggal: document.getElementById('kegTanggal').value,
        jam_mulai: document.getElementById('kegJamMulai').value,
        jam_selesai: document.getElementById('kegJamSelesai').value,
        lokasi: document.getElementById('kegLokasi').value.trim(),
        lat: parseFloat(document.getElementById('kegLat').value) || -7.6051,
        lng: parseFloat(document.getElementById('kegLng').value) || 111.9035,
        radius: parseInt(document.getElementById('kegRadius').value, 10) || 100,
        status: document.getElementById('kegStatus').value,
        aktif_foto: document.getElementById('kegAktifFoto').checked,
        validasi_gps: document.getElementById('kegValidasiGps').checked
      };

      try {
        if (id) {
          await apiFetch(`/admin/api/kegiatan/${id}`, { method: 'PUT', body: JSON.stringify(payload) });
          addLog(`Memperbarui kegiatan "${payload.nama}".`);
          showToast('Kegiatan berhasil diperbarui', 'success');
        } else {
          const res = await apiFetch('/admin/api/kegiatan', { method: 'POST', body: JSON.stringify(payload) });
          if (res.data?.id) selectedLaporanKegiatanId = res.data.id;
          addLog(`Menambahkan kegiatan baru "${payload.nama}".`);
          showToast('Kegiatan baru berhasil disimpan', 'success');
        }
        closeModal('kegiatanModal');
        await loadAllData();
      } catch (err) {
        showToast(err.message, 'error');
      } finally {
        btn.disabled = false;
      }
    });

    async function toggleKegiatanStatus(id) {
      try {
        const res = await apiFetch(`/admin/api/kegiatan/${id}/toggle-status`, { method: 'PATCH' });
        addLog(`Status kegiatan "${res.data.nama}" diubah menjadi ${res.data.status}.`);
        showToast(`Status diubah menjadi ${res.data.status}`, 'success');
        await loadAllData();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    async function toggleKegiatanOption(id, field) {
      try {
        const res = await apiFetch(`/admin/api/kegiatan/${id}/toggle-option`, {
          method: 'PATCH',
          body: JSON.stringify({ field })
        });
        const label = field === 'aktif_foto' ? 'Foto Kehadiran' : 'Validasi GPS';
        const stateText = res.data[field] ? 'diaktifkan' : 'dinonaktifkan';
        addLog(`${label} pada "${res.data.nama}" ${stateText}.`);
        showToast(`${label} ${stateText}`, 'success');
        await loadAllData();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    function deleteKegiatan(id) {
      const k = kegiatanList.find((item) => Number(item.id) === Number(id));
      if (!k) return;
      showConfirm('Hapus Kegiatan?', `Kegiatan "${k.nama}" beserta seluruh data absensinya akan dihapus permanen dari MySQL.`, async () => {
        try {
          await apiFetch(`/admin/api/kegiatan/${id}`, { method: 'DELETE' });
          addLog(`Menghapus kegiatan "${k.nama}".`);
          showToast('Kegiatan berhasil dihapus', 'success');
          await loadAllData();
        } catch (err) {
          showToast(err.message, 'error');
        }
      });
    }

    function copyKegiatanLink(id) {
      const k = kegiatanList.find((item) => Number(item.id) === Number(id));
      if (!k) return;
      copyTextFallback(getKegiatanUrl(k));
    }

    // =========================================================
    // 7. QR CODE MODAL, POSTER PNG & CETAK QR
    // =========================================================
    function openQrModal(id) {
      const k = kegiatanList.find((item) => Number(item.id) === Number(id));
      if (!k) return;
      currentQrKegiatan = k;
      const url = getKegiatanUrl(k);

      document.getElementById('qrModalTitle').textContent = k.nama;
      document.getElementById('qrModalSubtitle').textContent = `${formatDateId(k.tanggal)} • ${formatTimeHHMM(k.jam_mulai)}-${formatTimeHHMM(k.jam_selesai)} WIB • ${k.lokasi}`;
      document.getElementById('qrLinkInput').value = url;
      document.getElementById('btnQrOpenLink').href = url;

      const notice = document.getElementById('qrStatusNotice');
      if (k.status === 'Aktif') {
        notice.className = 'rounded-xl px-3.5 py-2.5 text-xs font-medium text-left flex items-start gap-2 border bg-emerald-50 border-emerald-200 text-emerald-800';
        notice.innerHTML = `<i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5"></i><span><strong>Link Aktif:</strong> Peserta dapat langsung mengisi absensi sesuai jadwal (${formatTimeHHMM(k.jam_mulai)}-${formatTimeHHMM(k.jam_selesai)} WIB).</span>`;
      } else if (k.status === 'Terjadwal') {
        notice.className = 'rounded-xl px-3.5 py-2.5 text-xs font-medium text-left flex items-start gap-2 border bg-blue-50 border-blue-200 text-blue-800';
        notice.innerHTML = `<i data-lucide="clock" class="w-4 h-4 text-blue-600 flex-shrink-0 mt-0.5"></i><span><strong>Belum Mulai:</strong> Peserta akan melihat halaman hitung mundur sampai waktu kegiatan dimulai.</span>`;
      } else {
        notice.className = 'rounded-xl px-3.5 py-2.5 text-xs font-medium text-left flex items-start gap-2 border bg-slate-100 border-slate-200 text-slate-700';
        notice.innerHTML = `<i data-lucide="lock" class="w-4 h-4 text-slate-500 flex-shrink-0 mt-0.5"></i><span><strong>Sudah Selesai:</strong> Formulir absensi otomatis dikunci.</span>`;
      }

      try {
        new QRious({
          element: document.getElementById('qrCanvas'),
          value: url,
          size: 220,
          level: 'H',
          foreground: '#064e3b',
          background: '#ffffff'
        });
      } catch (err) {
        showToast('Gagal merender QR Code', 'error');
      }

      openModal('qrModal');
      refreshIcons();
    }

    document.getElementById('btnQrCopyLink').addEventListener('click', () => {
      if (currentQrKegiatan) copyTextFallback(getKegiatanUrl(currentQrKegiatan));
    });

    document.getElementById('btnQrDownloadPng').addEventListener('click', () => {
      if (!currentQrKegiatan) return;
      try {
        const poster = document.createElement('canvas');
        poster.width = 800;
        poster.height = 1040;
        const ctx = poster.getContext('2d');

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, 800, 1040);

        const grad = ctx.createLinearGradient(0, 0, 800, 210);
        grad.addColorStop(0, '#007A4D');
        grad.addColorStop(1, '#005C3A');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, 800, 210);

        ctx.fillStyle = '#facc15';
        ctx.fillRect(0, 204, 800, 6);

        ctx.fillStyle = '#ffffff';
        ctx.textAlign = 'center';
        ctx.font = '700 26px Inter, sans-serif';
        ctx.fillText('KANTOR KEMENTERIAN AGAMA KAB. NGANJUK', 400, 88);
        ctx.font = '600 20px Inter, sans-serif';
        ctx.fillStyle = '#d1fae5';
        ctx.fillText('SCAN QR CODE UNTUK ABSENSI KEHADIRAN', 400, 132);

        ctx.fillStyle = '#0f172a';
        ctx.font = '700 30px Inter, sans-serif';
        ctx.fillText(currentQrKegiatan.nama.slice(0, 42), 400, 285);

        ctx.fillStyle = '#475569';
        ctx.font = '500 20px Inter, sans-serif';
        ctx.fillText(`${formatDateId(currentQrKegiatan.tanggal)}  •  ${formatTimeHHMM(currentQrKegiatan.jam_mulai)} - ${formatTimeHHMM(currentQrKegiatan.jam_selesai)} WIB`, 400, 326);
        ctx.fillText(currentQrKegiatan.lokasi, 400, 360);

        const qrTemp = document.createElement('canvas');
        new QRious({
          element: qrTemp,
          value: getKegiatanUrl(currentQrKegiatan),
          size: 460,
          level: 'H',
          foreground: '#064e3b',
          background: '#ffffff'
        });

        ctx.strokeStyle = '#d1fae5';
        ctx.lineWidth = 4;
        ctx.strokeRect(150, 400, 500, 500);
        ctx.drawImage(qrTemp, 170, 420, 460, 460);

        ctx.fillStyle = '#64748b';
        ctx.font = '500 16px Inter, sans-serif';
        ctx.fillText(getKegiatanUrl(currentQrKegiatan), 400, 955);
        ctx.fillStyle = '#059669';
        ctx.font = '600 18px Inter, sans-serif';
        ctx.fillText('Arahkan kamera HP Anda ke QR Code di atas', 400, 995);

        const link = document.createElement('a');
        link.download = `QR_${currentQrKegiatan.kode_kegiatan}.png`;
        link.href = poster.toDataURL('image/png');
        link.click();
        showToast('Poster QR Code berhasil diunduh', 'success');
      } catch (err) {
        showToast('Gagal membuat poster QR Code', 'error');
      }
    });

    document.getElementById('btnQrPrint').addEventListener('click', () => {
      if (!currentQrKegiatan) return;
      const qrDataUrl = document.getElementById('qrCanvas').toDataURL('image/png');
      document.getElementById('printArea').innerHTML = `
        <div style="text-align:center; max-width:600px; margin:0 auto; font-family:Inter,sans-serif; padding:24px; border:2px solid #047857; border-radius:16px;">
          <img src="/images/logo-kemenag.webp" alt="Logo Kemenag" style="width:64px; height:64px; object-fit:contain; margin:0 auto 10px;" />
          <h2 style="margin:0; color:#065f46; font-size:20px;">KANTOR KEMENTERIAN AGAMA KAB. NGANJUK</h2>
          <p style="margin:6px 0 20px; color:#475569; font-size:13px;">QR CODE FORM ABSENSI KEGIATAN</p>
          <h1 style="margin:0 0 8px; font-size:24px; color:#0f172a;">${escapeHtml(currentQrKegiatan.nama)}</h1>
          <p style="margin:0 0 24px; color:#475569; font-size:14px;">${formatDateId(currentQrKegiatan.tanggal)} • ${formatTimeHHMM(currentQrKegiatan.jam_mulai)}-${formatTimeHHMM(currentQrKegiatan.jam_selesai)} WIB • ${escapeHtml(currentQrKegiatan.lokasi)}</p>
          <img src="${qrDataUrl}" style="width:280px; height:280px; margin:0 auto; border:1px solid #e2e8f0; padding:12px; border-radius:12px;" />
          <p style="margin:20px 0 0; font-size:12px; color:#64748b; word-break:break-all;">${escapeHtml(getKegiatanUrl(currentQrKegiatan))}</p>
        </div>
      `;
      window.print();
    });

    // =========================================================
    // 8. LAPORAN KEHADIRAN (REAL MYSQL)
    // =========================================================
    function openLaporanForKegiatan(id) {
      selectedLaporanKegiatanId = id;
      populateLaporanSelect();
      switchTab('laporan');
    }

    function populateSatkerFilters() {
      const satkers = [...new Set(pegawaiList.map((p) => p.satuan_kerja).filter(Boolean))].sort();
      ['filterSatkerPegawai', 'filterLaporanSatker'].forEach((elId) => {
        const sel = document.getElementById(elId);
        const prev = sel.value || 'ALL';
        sel.innerHTML = `<option value="ALL">Semua Satuan Kerja</option>` +
          satkers.map((s) => `<option value="${escapeHtml(s)}">${escapeHtml(s)}</option>`).join('');
        sel.value = satkers.includes(prev) ? prev : 'ALL';
      });
    }

    function populateLaporanSelect() {
      const sel = document.getElementById('selectLaporanKegiatan');
      if (kegiatanList.length === 0) {
        sel.innerHTML = `<option value="">Belum ada kegiatan</option>`;
        return;
      }
      sel.innerHTML = kegiatanList.map((k) =>
        `<option value="${k.id}" ${Number(k.id) === Number(selectedLaporanKegiatanId) ? 'selected' : ''}>${escapeHtml(k.nama)} (${formatDateId(k.tanggal)})</option>`
      ).join('');
    }

    function renderLaporanTable() {
      const tbody = document.getElementById('laporanTableBody');
      if (!currentLaporanData || !currentLaporanData.kegiatan) {
        tbody.innerHTML = `<tr><td colspan="5" class="py-10 text-center text-xs text-slate-400">Pilih atau tambahkan kegiatan terlebih dahulu.</td></tr>`;
        return;
      }

      const { kegiatan: keg, kpi, rows: allRows } = currentLaporanData;
      const kegFotoOn = Boolean(keg.aktif_foto);
      const kegGpsOn = Boolean(keg.validasi_gps);

      document.getElementById('laporanKegiatanMeta').innerHTML = `
        <span class="font-semibold text-slate-700">${escapeHtml(keg.nama)}</span>
        <span>• ${formatDateId(keg.tanggal)} (${formatTimeHHMM(keg.jam_mulai)}-${formatTimeHHMM(keg.jam_selesai)} WIB)</span>
        <span>• ${escapeHtml(keg.lokasi)} ${kegGpsOn ? `(Radius ${keg.radius}m)` : ''}</span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border ${getStatusBadgeClass(keg.status)}">${escapeHtml(keg.status)}</span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border ${kegFotoOn ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200'}">Foto: ${kegFotoOn ? 'Aktif' : 'Nonaktif'}</span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border ${kegGpsOn ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-slate-500 border-slate-200'}">GPS: ${kegGpsOn ? 'Aktif' : 'Nonaktif'}</span>
      `;

      document.getElementById('lapKpiTotal').textContent = kpi.total;
      document.getElementById('lapKpiHadir').textContent = kpi.hadir;
      document.getElementById('lapKpiBelum').textContent = kpi.belum;
      document.getElementById('lapPersenText').textContent = `${kpi.persen}%`;
      document.getElementById('lapProgressBar').style.width = `${kpi.persen}%`;

      const q = document.getElementById('searchLaporan').value.trim().toLowerCase();
      const statusF = document.getElementById('filterLaporanStatus').value;
      const satkerF = document.getElementById('filterLaporanSatker').value;

      const filtered = allRows.filter((r) => {
        const matchQ = !q || r.nip.includes(q) || r.nama.toLowerCase().includes(q) || r.jabatan.toLowerCase().includes(q);
        const matchStatus = statusF === 'ALL' || (statusF === 'HADIR' && r.sudah_absen) || (statusF === 'BELUM' && !r.sudah_absen);
        const matchSatker = satkerF === 'ALL' || r.satuan_kerja === satkerF;
        return matchQ && matchStatus && matchSatker;
      });

      if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="py-10 text-center text-xs text-slate-400">Tidak ada data pegawai sesuai filter.</td></tr>`;
        return;
      }

      tbody.innerHTML = filtered.map((r) => `
        <tr class="hover:bg-slate-50/70 transition">
          <td class="py-3 px-4">
            <p class="font-semibold text-slate-800">${escapeHtml(r.nama)}</p>
            <p class="text-[11px] font-mono text-slate-500">${escapeHtml(r.nip)}</p>
          </td>
          <td class="py-3 px-4 text-xs">
            <p class="font-medium text-slate-700">${escapeHtml(r.jabatan)}</p>
            <p class="text-slate-500">${escapeHtml(r.satuan_kerja)}</p>
          </td>
          <td class="py-3 px-4">
            ${r.sudah_absen
              ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah Absen</span>`
              : `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Belum Absen</span>`
            }
          </td>
          <td class="py-3 px-4 text-xs text-slate-600">
            ${r.absensi
              ? `<p class="font-medium text-slate-700">${escapeHtml(r.absensi.waktu)}</p>
                 <p class="text-[11px] text-slate-500">${escapeHtml(r.absensi.metode_foto)} • ${kegGpsOn ? `Jarak ${r.absensi.jarak_meter}m` : 'GPS Nonaktif'}</p>`
              : `<span class="text-slate-400">-</span>`
            }
          </td>
          <td class="py-3 px-4 text-right">
            ${r.absensi
              ? `<button type="button" onclick="openDetailAbsensi(${r.pegawai_id})" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold transition">Lihat Bukti</button>`
              : `<span class="text-xs text-slate-300">-</span>`
            }
          </td>
        </tr>
      `).join('');
    }

    document.getElementById('selectLaporanKegiatan').addEventListener('change', async (e) => {
      selectedLaporanKegiatanId = e.target.value;
      await loadLaporanData(selectedLaporanKegiatanId);
    });
    document.getElementById('btnRefreshLaporan').addEventListener('click', async () => {
      if (selectedLaporanKegiatanId) {
        await loadLaporanData(selectedLaporanKegiatanId);
        showToast('Laporan kehadiran diperbarui', 'success');
      }
    });
    document.getElementById('searchLaporan').addEventListener('input', renderLaporanTable);
    document.getElementById('filterLaporanStatus').addEventListener('change', renderLaporanTable);
    document.getElementById('filterLaporanSatker').addEventListener('change', renderLaporanTable);
    document.getElementById('btnLaporanQr').addEventListener('click', () => {
      if (selectedLaporanKegiatanId) openQrModal(selectedLaporanKegiatanId);
    });

    function openDetailAbsensi(pegawaiId) {
      if (!currentLaporanData) return;
      const row = currentLaporanData.rows.find((r) => Number(r.pegawai_id) === Number(pegawaiId));
      if (!row || !row.absensi) return;
      const rec = row.absensi;
      const kegGpsOn = Boolean(currentLaporanData.kegiatan.validasi_gps);

      document.getElementById('detailAbsensiBody').innerHTML = `
        <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-200/80 space-y-1.5">
          <div class="flex justify-between gap-2"><span class="text-slate-500">Nama</span><span class="font-semibold text-slate-800 text-right">${escapeHtml(row.nama)}</span></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">NIP</span><span class="font-mono font-semibold text-slate-800">${escapeHtml(row.nip)}</span></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Satuan Kerja</span><span class="font-medium text-slate-700 text-right">${escapeHtml(row.satuan_kerja)}</span></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Waktu Absen</span><span class="font-semibold text-emerald-700">${escapeHtml(rec.waktu)}</span></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Metode &amp; GPS</span><span class="font-medium text-slate-700">${escapeHtml(rec.metode_foto)} (${kegGpsOn ? `${rec.jarak_meter}m` : 'GPS Nonaktif'})</span></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div class="rounded-xl border border-slate-200 p-2.5 text-center bg-slate-50">
            <p class="text-[11px] font-semibold text-slate-600 mb-2">Foto Kehadiran</p>
            ${rec.foto_url
              ? `<a href="${escapeHtml(rec.foto_url)}" target="_blank" rel="noopener noreferrer"><img src="${escapeHtml(rec.foto_url)}" alt="Foto Kehadiran" class="w-full h-28 object-cover rounded-lg border border-slate-200 bg-black" /></a>`
              : `<div class="h-28 flex items-center justify-center text-xs text-slate-400 bg-slate-100 rounded-lg">Tanpa Foto</div>`
            }
          </div>
          <div class="rounded-xl border border-slate-200 p-2.5 text-center bg-white">
            <p class="text-[11px] font-semibold text-slate-600 mb-2">Tanda Tangan</p>
            <img src="${escapeHtml(rec.ttd_url)}" alt="Tanda Tangan" class="w-full h-28 object-contain rounded-lg border border-dashed border-slate-200 bg-white p-1" />
          </div>
        </div>
      `;
      openModal('detailAbsensiModal');
    }

    document.getElementById('btnExportLaporanXlsx').addEventListener('click', () => {
      if (!currentLaporanData || typeof XLSX === 'undefined') return showToast('Data laporan belum siap', 'error');
      const { kegiatan: keg, rows } = currentLaporanData;
      const data = rows.map((r, idx) => ({
        No: idx + 1,
        NIP: r.nip,
        Nama: r.nama,
        Jabatan: r.jabatan,
        'Satuan Kerja': r.satuan_kerja,
        Status: r.sudah_absen ? 'Sudah Absen' : 'Belum Absen',
        'Waktu Absen': r.absensi ? r.absensi.waktu : '-',
        Metode: r.absensi ? r.absensi.metode_foto : '-',
        'Jarak (m)': r.absensi ? (keg.validasi_gps ? r.absensi.jarak_meter : 'GPS Nonaktif') : '-'
      }));
      const ws = XLSX.utils.json_to_sheet(data);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'Laporan Kehadiran');
      XLSX.writeFile(wb, `Laporan_${keg.kode_kegiatan}_${String(keg.tanggal).slice(0, 10)}.xlsx`);
      showToast('Laporan Excel berhasil diunduh', 'success');
    });

    document.getElementById('btnPrintLaporan').addEventListener('click', () => {
      if (!currentLaporanData) return;
      const { kegiatan: keg, rows } = currentLaporanData;
      const rowsHtml = rows.map((r, idx) => `
        <tr>
          <td style="border:1px solid #cbd5e1; padding:6px 8px; text-align:center;">${idx + 1}</td>
          <td style="border:1px solid #cbd5e1; padding:6px 8px; font-family:monospace;">${escapeHtml(r.nip)}</td>
          <td style="border:1px solid #cbd5e1; padding:6px 8px;">${escapeHtml(r.nama)}</td>
          <td style="border:1px solid #cbd5e1; padding:6px 8px;">${escapeHtml(r.jabatan)}</td>
          <td style="border:1px solid #cbd5e1; padding:6px 8px;">${escapeHtml(r.satuan_kerja)}</td>
          <td style="border:1px solid #cbd5e1; padding:6px 8px; text-align:center;">${r.sudah_absen ? 'Hadir' : 'Belum'}</td>
          <td style="border:1px solid #cbd5e1; padding:6px 8px;">${r.absensi ? escapeHtml(r.absensi.waktu) : '-'}</td>
        </tr>
      `).join('');

      document.getElementById('printArea').innerHTML = `
        <div style="font-family:Inter,sans-serif; font-size:12px;">
          <div style="text-align:center; border-bottom:2px solid #0f172a; padding-bottom:10px; margin-bottom:16px;">
            <img src="/images/logo-kemenag.webp" alt="Logo Kemenag" style="width:52px; height:52px; object-fit:contain; margin:0 auto 6px;" />
            <h2 style="margin:0; font-size:16px;">KANTOR KEMENTERIAN AGAMA KABUPATEN NGANJUK</h2>
            <p style="margin:4px 0 0; font-size:12px;">DAFTAR HADIR KEGIATAN</p>
          </div>
          <p style="margin:2px 0;"><strong>Kegiatan:</strong> ${escapeHtml(keg.nama)} (${escapeHtml(keg.kode_kegiatan)})</p>
          <p style="margin:2px 0;"><strong>Tanggal / Waktu:</strong> ${formatDateId(keg.tanggal)} (${formatTimeHHMM(keg.jam_mulai)} - ${formatTimeHHMM(keg.jam_selesai)} WIB)</p>
          <p style="margin:2px 0 14px;"><strong>Lokasi:</strong> ${escapeHtml(keg.lokasi)}</p>
          <table style="width:100%; border-collapse:collapse; font-size:11px;">
            <thead>
              <tr style="background:#f1f5f9;">
                <th style="border:1px solid #cbd5e1; padding:6px 8px;">No</th>
                <th style="border:1px solid #cbd5e1; padding:6px 8px;">NIP</th>
                <th style="border:1px solid #cbd5e1; padding:6px 8px;">Nama</th>
                <th style="border:1px solid #cbd5e1; padding:6px 8px;">Jabatan</th>
                <th style="border:1px solid #cbd5e1; padding:6px 8px;">Satuan Kerja</th>
                <th style="border:1px solid #cbd5e1; padding:6px 8px;">Status</th>
                <th style="border:1px solid #cbd5e1; padding:6px 8px;">Waktu</th>
              </tr>
            </thead>
            <tbody>${rowsHtml}</tbody>
          </table>
        </div>
      `;
      window.print();
    });

    // =========================================================
    // 9. MANAJEMEN PEGAWAI + IMPOR/EKSPOR XLSX (REAL MYSQL)
    // =========================================================
    function renderPegawai() {
      const q = document.getElementById('searchPegawai').value.trim().toLowerCase();
      const satkerF = document.getElementById('filterSatkerPegawai').value;

      const filtered = pegawaiList.filter((p) => {
        const matchQ = !q || p.nip.includes(q) || p.nama.toLowerCase().includes(q) || p.jabatan.toLowerCase().includes(q);
        const matchS = satkerF === 'ALL' || p.satuan_kerja === satkerF;
        return matchQ && matchS;
      });

      const tbody = document.getElementById('pegawaiTableBody');
      if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="py-10 text-center text-xs text-slate-400">Tidak ada data pegawai.</td></tr>`;
      } else {
        tbody.innerHTML = filtered.map((p) => `
          <tr class="hover:bg-slate-50/70 transition">
            <td class="py-3 px-4">
              <input type="checkbox" class="peg-check rounded border-slate-300 text-emerald-600" value="${escapeHtml(p.nip)}" ${selectedPegawaiNips.has(p.nip) ? 'checked' : ''} />
            </td>
            <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-700">${escapeHtml(p.nip)}</td>
            <td class="py-3 px-4 font-semibold text-slate-800">${escapeHtml(p.nama)}</td>
            <td class="py-3 px-4 text-xs text-slate-600">${escapeHtml(p.jabatan)}</td>
            <td class="py-3 px-4 text-xs text-slate-600">${escapeHtml(p.satuan_kerja)}</td>
            <td class="py-3 px-5 text-right whitespace-nowrap">
              <button type="button" onclick="openEditPegawai(${p.id})" class="p-1.5 rounded-lg text-slate-600 hover:bg-slate-100" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></button>
              <button type="button" onclick="deletePegawai(${p.id})" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
            </td>
          </tr>
        `).join('');
      }

      document.querySelectorAll('.peg-check').forEach((cb) => {
        cb.addEventListener('change', () => {
          if (cb.checked) selectedPegawaiNips.add(cb.value);
          else selectedPegawaiNips.delete(cb.value);
          updateBulkBar();
        });
      });
      updateBulkBar();
      refreshIcons();
    }

    function updateBulkBar() {
      const bar = document.getElementById('bulkDeleteBar');
      document.getElementById('selectedCountText').textContent = selectedPegawaiNips.size;
      if (selectedPegawaiNips.size > 0) {
        bar.classList.remove('hidden');
        bar.classList.add('flex');
      } else {
        bar.classList.add('hidden');
        bar.classList.remove('flex');
      }
    }

    document.getElementById('checkAllPegawai').addEventListener('change', (e) => {
      document.querySelectorAll('.peg-check').forEach((cb) => {
        cb.checked = e.target.checked;
        if (cb.checked) selectedPegawaiNips.add(cb.value);
        else selectedPegawaiNips.delete(cb.value);
      });
      updateBulkBar();
    });

    document.getElementById('btnBulkDeletePegawai').addEventListener('click', () => {
      const nips = Array.from(selectedPegawaiNips);
      if (nips.length === 0) return;
      showConfirm('Hapus Pegawai Terpilih?', `${nips.length} data pegawai terpilih akan dihapus dari database MySQL.`, async () => {
        try {
          const res = await apiFetch('/admin/api/pegawai/bulk-delete', {
            method: 'POST',
            body: JSON.stringify({ nips })
          });
          selectedPegawaiNips.clear();
          document.getElementById('checkAllPegawai').checked = false;
          addLog(res.message);
          showToast(res.message, 'success');
          await loadAllData();
        } catch (err) {
          showToast(err.message, 'error');
        }
      });
    });

    document.getElementById('searchPegawai').addEventListener('input', renderPegawai);
    document.getElementById('filterSatkerPegawai').addEventListener('change', renderPegawai);

    document.getElementById('btnOpenAddPegawai').addEventListener('click', () => {
      document.getElementById('pegawaiModalTitle').textContent = 'Tambah Pegawai';
      document.getElementById('pegId').value = '';
      document.getElementById('pegNip').value = '';
      document.getElementById('pegNama').value = '';
      document.getElementById('pegJabatan').value = '';
      document.getElementById('pegSatker').value = '';
      openModal('pegawaiModal');
    });

    function openEditPegawai(id) {
      const p = pegawaiList.find((item) => Number(item.id) === Number(id));
      if (!p) return;
      document.getElementById('pegawaiModalTitle').textContent = 'Edit Pegawai';
      document.getElementById('pegId').value = p.id;
      document.getElementById('pegNip').value = p.nip;
      document.getElementById('pegNama').value = p.nama;
      document.getElementById('pegJabatan').value = p.jabatan;
      document.getElementById('pegSatker').value = p.satuan_kerja;
      openModal('pegawaiModal');
    }

    document.getElementById('pegNip').addEventListener('input', (e) => {
      e.target.value = e.target.value.replace(/\D/g, '');
    });

    document.getElementById('pegawaiForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const id = document.getElementById('pegId').value;
      const btn = document.getElementById('btnSubmitPegawai');
      const payload = {
        nip: document.getElementById('pegNip').value.trim(),
        nama: document.getElementById('pegNama').value.trim(),
        jabatan: document.getElementById('pegJabatan').value.trim(),
        satuan_kerja: document.getElementById('pegSatker').value.trim()
      };

      if (!/^\d{18}$/.test(payload.nip)) {
        showToast('NIP wajib berupa 18 digit angka', 'error');
        return;
      }

      btn.disabled = true;
      try {
        if (id) {
          await apiFetch(`/admin/api/pegawai/${id}`, { method: 'PUT', body: JSON.stringify(payload) });
          addLog(`Memperbarui pegawai ${payload.nama}.`);
          showToast('Data pegawai berhasil diperbarui', 'success');
        } else {
          await apiFetch('/admin/api/pegawai', { method: 'POST', body: JSON.stringify(payload) });
          addLog(`Menambahkan pegawai baru ${payload.nama}.`);
          showToast('Pegawai berhasil ditambahkan', 'success');
        }
        closeModal('pegawaiModal');
        await loadAllData();
      } catch (err) {
        showToast(err.message, 'error');
      } finally {
        btn.disabled = false;
      }
    });

    function deletePegawai(id) {
      const p = pegawaiList.find((item) => Number(item.id) === Number(id));
      if (!p) return;
      showConfirm('Hapus Pegawai?', `Hapus data pegawai "${p.nama}" (${p.nip}) dari database?`, async () => {
        try {
          await apiFetch(`/admin/api/pegawai/${id}`, { method: 'DELETE' });
          selectedPegawaiNips.delete(p.nip);
          addLog(`Menghapus pegawai ${p.nama}.`);
          showToast('Data pegawai berhasil dihapus', 'success');
          await loadAllData();
        } catch (err) {
          showToast(err.message, 'error');
        }
      });
    }

    // Download Template & Export Pegawai XLSX
    document.getElementById('btnDownloadTemplateXlsx').addEventListener('click', () => {
      if (typeof XLSX === 'undefined') return showToast('Library Excel belum siap', 'error');
      const sample = [
        { NIP: '199105122020121004', Nama: 'Contoh Pegawai 1', Jabatan: 'Pranata Komputer', 'Satuan Kerja': 'Subbagian Tata Usaha' },
        { NIP: '198908212015032009', Nama: 'Contoh Pegawai 2', Jabatan: 'Analis Kepegawaian', 'Satuan Kerja': 'Seksi Pendidikan Madrasah' }
      ];
      const ws = XLSX.utils.json_to_sheet(sample);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'Template Pegawai');
      XLSX.writeFile(wb, 'Template_Import_Pegawai_Kemenag.xlsx');
      showToast('Template XLSX berhasil diunduh', 'success');
    });

    document.getElementById('btnExportPegawaiXlsx').addEventListener('click', () => {
      if (typeof XLSX === 'undefined') return showToast('Library Excel belum siap', 'error');
      const data = pegawaiList.map((p) => ({
        NIP: p.nip, Nama: p.nama, Jabatan: p.jabatan, 'Satuan Kerja': p.satuan_kerja
      }));
      const ws = XLSX.utils.json_to_sheet(data);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'Data Pegawai');
      XLSX.writeFile(wb, 'Data_Pegawai_Kemenag_Nganjuk.xlsx');
      showToast('Data pegawai berhasil diexport ke XLSX', 'success');
    });

    // Impor XLSX -> MySQL
    document.getElementById('btnOpenImportXlsx').addEventListener('click', () => {
      parsedImportRows = [];
      document.getElementById('xlsxFileInput').value = '';
      document.getElementById('importPreviewWrap').classList.add('hidden');
      document.getElementById('btnConfirmImport').disabled = true;
      openModal('importModal');
      refreshIcons();
    });

    function handleXlsxFile(file) {
      if (!file || typeof XLSX === 'undefined') return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        try {
          const wb = XLSX.read(new Uint8Array(ev.target.result), { type: 'array' });
          const sheet = wb.Sheets[wb.SheetNames[0]];
          const rawRows = XLSX.utils.sheet_to_json(sheet, { defval: '' });

          parsedImportRows = rawRows.map((row) => {
            const norm = {};
            Object.keys(row).forEach((k) => { norm[k.trim().toLowerCase()] = String(row[k]).trim(); });
            const nip = (norm['nip'] || '').replace(/\D/g, '');
            const nama = norm['nama'] || norm['nama lengkap'] || '';
            const jabatan = norm['jabatan'] || '';
            const satuan_kerja = norm['satuan kerja'] || norm['satker'] || '';
            const valid = /^\d{18}$/.test(nip) && nama.length > 0 && jabatan.length > 0 && satuan_kerja.length > 0;
            const isDup = pegawaiList.some((p) => p.nip === nip);
            return { nip, nama, jabatan, satuan_kerja, valid, isDup };
          });

          const validCount = parsedImportRows.filter((r) => r.valid).length;
          document.getElementById('importSummaryText').textContent = `Ditemukan ${parsedImportRows.length} baris (${validCount} valid, ${parsedImportRows.length - validCount} tidak valid)`;
          document.getElementById('importPreviewBody').innerHTML = parsedImportRows.slice(0, 50).map((r) => `
            <tr class="${r.valid ? '' : 'bg-red-50/70'}">
              <td class="py-1.5 px-3 font-mono">${escapeHtml(r.nip || '-')}</td>
              <td class="py-1.5 px-3">${escapeHtml(r.nama || '-')}</td>
              <td class="py-1.5 px-3">${escapeHtml(r.jabatan || '-')}</td>
              <td class="py-1.5 px-3">${escapeHtml(r.satuan_kerja || '-')}</td>
              <td class="py-1.5 px-3">
                ${r.valid
                  ? `<span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 font-semibold">${r.isDup ? 'Duplikat' : 'Valid'}</span>`
                  : `<span class="px-1.5 py-0.5 rounded bg-red-100 text-red-700 font-semibold">Error</span>`
                }
              </td>
            </tr>
          `).join('');

          document.getElementById('importPreviewWrap').classList.remove('hidden');
          document.getElementById('btnConfirmImport').disabled = validCount === 0;
        } catch (err) {
          showToast('Gagal membaca file XLSX.', 'error');
        }
      };
      reader.readAsArrayBuffer(file);
    }

    document.getElementById('xlsxFileInput').addEventListener('change', (e) => {
      if (e.target.files[0]) handleXlsxFile(e.target.files[0]);
    });

    const dropzone = document.getElementById('xlsxDropzone');
    dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('border-emerald-500', 'bg-emerald-50/50'); });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('border-emerald-500', 'bg-emerald-50/50'));
    dropzone.addEventListener('drop', (e) => {
      e.preventDefault();
      dropzone.classList.remove('border-emerald-500', 'bg-emerald-50/50');
      if (e.dataTransfer.files[0]) handleXlsxFile(e.dataTransfer.files[0]);
    });

    document.getElementById('btnConfirmImport').addEventListener('click', async () => {
      const btn = document.getElementById('btnConfirmImport');
      const dupMode = document.querySelector('input[name="dupMode"]:checked').value;
      const validRows = parsedImportRows
        .filter((r) => r.valid)
        .map(({ nip, nama, jabatan, satuan_kerja }) => ({ nip, nama, jabatan, satuan_kerja }));

      if (validRows.length === 0) return;
      btn.disabled = true;
      try {
        const res = await apiFetch('/admin/api/pegawai/import', {
          method: 'POST',
          body: JSON.stringify({ dup_mode: dupMode, rows: validRows })
        });
        addLog(res.message);
        closeModal('importModal');
        showToast(res.message, 'success');
        await loadAllData();
      } catch (err) {
        showToast(err.message, 'error');
      } finally {
        btn.disabled = false;
      }
    });

    // =========================================================
    // 10. INIT SAAT HALAMAN DIMUAT
    // =========================================================
    window.addEventListener('load', async () => {
      switchTab('dashboard');
      await loadAllData();
    });
  </script>
</body>
</html>