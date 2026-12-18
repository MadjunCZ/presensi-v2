@php
  $ogTitle = $kegiatan
    ? 'Absensi: ' . $kegiatan->nama
    : 'Form Absensi - Kemenag Kab. Nganjuk';
  $ogTanggal = $kegiatan && $kegiatan->tanggal
    ? \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y')
    : '-';
  $ogJam = $kegiatan
    ? substr((string) $kegiatan->jam_mulai, 0, 5) . ' - ' . substr((string) $kegiatan->jam_selesai, 0, 5) . ' WIB'
    : '-';
  $ogDesc = $kegiatan
    ? "📅 {$ogTanggal} | 🕒 {$ogJam} | 📍 {$kegiatan->lokasi} — Kantor Kementerian Agama Kab. Nganjuk"
    : 'Formulir Absensi Digital Kantor Kementerian Agama Kabupaten Nganjuk';
  $ogImage = asset('images/logo-kemenag-og.png') . '?v=144';
  $ogUrl = url()->current();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>{{ $ogTitle }} - Kemenag Kab. Nganjuk</title>
  <meta name="description" content="{{ $ogDesc }}" />
  <link rel="icon" type="image/webp" href="{{ asset('images/logo-kemenag.webp') }}" />

  <!-- Open Graph / WhatsApp / Telegram Share Preview (Detail Kegiatan + Thumbnail Kecil) -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Kemenag Kab. Nganjuk" />
  <meta property="og:url" content="{{ $ogUrl }}" />
  <meta property="og:title" content="{{ $ogTitle }}" />
  <meta property="og:description" content="{{ $ogDesc }}" />
  <meta property="og:image" content="{{ $ogImage }}" />
  <meta property="og:image:type" content="image/png" />
  <meta property="og:image:width" content="144" />
  <meta property="og:image:height" content="144" />
  <meta property="og:image:alt" content="Logo Kemenag Kab. Nganjuk" />

  <!-- Twitter / X Card (summary = thumbnail kecil di samping, bukan banner besar) -->
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:title" content="{{ $ogTitle }}" />
  <meta name="twitter:description" content="{{ $ogDesc }}" />
  <meta name="twitter:image" content="{{ $ogImage }}" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

  <style>
    body {
      font-family: 'Inter', system-ui, sans-serif;
      background-color: #f3f4f6;
      -webkit-tap-highlight-color: transparent;
    }
    .leaflet-container { z-index: 10; font-family: 'Inter', system-ui, sans-serif; }
    .leaflet-top.leaflet-left .leaflet-control-zoom {
      border: 1px solid rgba(226, 232, 240, 0.85) !important;
      border-radius: 0.75rem !important;
      box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.12) !important;
      overflow: hidden;
      background: rgba(255, 255, 255, 0.95) !important;
      margin-top: 10px !important;
      margin-left: 10px !important;
    }
    .leaflet-control-zoom a {
      width: 34px !important;
      height: 34px !important;
      line-height: 34px !important;
      font-size: 16px !important;
      font-weight: 600 !important;
      color: #334155 !important;
      background: transparent !important;
    }
    .leaflet-control-attribution {
      font-size: 10px !important;
      background: rgba(255, 255, 255, 0.82) !important;
      color: #64748b !important;
      border-top-left-radius: 0.5rem;
      padding: 2px 8px !important;
    }
    .custom-leaflet-icon { background: transparent !important; border: none !important; }
    #signatureCanvas { touch-action: none; }
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-slide-up { animation: fadeSlideUp 0.25s ease-out forwards; }
  </style>
</head>
<body class="min-h-screen text-gray-800 antialiased pb-12">

  <!-- TOP NAVIGATION BAR -->
  <header class="sticky top-0 z-40 bg-[#006840] text-white shadow-md border-b border-yellow-400/30">
    <div class="max-w-5xl mx-auto px-4 py-2.5 flex items-center gap-2.5">
      <div class="w-8 h-8 flex-shrink-0 flex items-center justify-center">
        <img src="{{ asset('images/logo-kemenag.webp') }}" alt="Logo Kemenag" class="w-8 h-8 object-contain drop-shadow-sm" />
      </div>
      <div class="leading-tight">
        <h1 class="text-sm sm:text-base font-bold tracking-tight">Form Absensi</h1>
        <p class="text-[11px] sm:text-xs text-emerald-100/90 font-normal">Kantor Kementerian Agama Kab. Nganjuk</p>
      </div>
    </div>
  </header>

  <main class="max-w-xl mx-auto px-3 sm:px-4 pt-5 space-y-4">

    <!-- KARTU 1: HERO KEGIATAN -->
    <section id="heroCard" class="bg-gradient-to-br from-[#007A4D] to-[#005C3A] rounded-xl shadow-md px-6 py-6 text-center text-white relative overflow-hidden">
      <div class="relative z-10 flex flex-col items-center">
        <div class="w-11 h-11 mb-2.5 flex items-center justify-center">
          <img src="{{ asset('images/logo-kemenag.webp') }}" alt="Emblem Kemenag" class="w-11 h-11 object-contain drop-shadow" />
        </div>
        <span id="heroStatusBadge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/15 text-emerald-100 border border-white/20 mb-2"></span>
        <h2 id="heroTitle" class="text-xl sm:text-2xl font-bold tracking-wide">Memuat Kegiatan...</h2>
        <p id="heroSubtitle" class="text-xs sm:text-sm text-emerald-100/90 mt-1"></p>
      </div>
    </section>

    <!-- KARTU 2: DETAIL KEGIATAN -->
    <section id="detailKegiatanCard" class="bg-white rounded-xl shadow-sm border border-gray-200/80 border-l-4 border-l-emerald-600 p-4 sm:p-5">
      <div class="flex items-center gap-2 text-emerald-700 font-semibold text-sm mb-3">
        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
        </svg>
        <span>Detail Kegiatan</span>
      </div>
      <ul class="space-y-2 text-xs sm:text-sm text-gray-600">
        <li class="flex items-center gap-2.5">
          <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          <span id="detailTanggal">-</span>
        </li>
        <li class="flex items-center gap-2.5">
          <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          <span id="detailWaktu">-</span>
        </li>
        <li class="flex items-center gap-2.5">
          <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" /></svg>
          <span id="detailLokasi">-</span>
        </li>
      </ul>
    </section>

    <!-- KARTU STATUS LINK (BELUM MULAI / SELESAI / TIDAK VALID) -->
    <section id="statusGateCard" class="hidden bg-white rounded-xl shadow-sm border border-gray-200/80 p-6 sm:p-8 text-center animate-fade-slide-up">
      <div id="statusGateIconWrap" class="w-16 h-16 mx-auto mb-4 rounded-2xl flex items-center justify-center"></div>
      <span id="statusGatePill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border mb-3"></span>
      <h3 id="statusGateTitle" class="text-lg sm:text-xl font-bold text-slate-800"></h3>
      <p id="statusGateDesc" class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-md mx-auto leading-relaxed"></p>

      <div id="countdownWrap" class="hidden mt-5 pt-4 border-t border-slate-100">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Absensi Dibuka Dalam</p>
        <div class="grid grid-cols-4 gap-2 max-w-xs mx-auto">
          <div class="rounded-xl bg-slate-50 border border-slate-200/80 py-2.5 px-1"><p id="cdDays" class="text-lg sm:text-xl font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] font-medium text-slate-500">Hari</p></div>
          <div class="rounded-xl bg-slate-50 border border-slate-200/80 py-2.5 px-1"><p id="cdHours" class="text-lg sm:text-xl font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] font-medium text-slate-500">Jam</p></div>
          <div class="rounded-xl bg-slate-50 border border-slate-200/80 py-2.5 px-1"><p id="cdMinutes" class="text-lg sm:text-xl font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] font-medium text-slate-500">Menit</p></div>
          <div class="rounded-xl bg-slate-50 border border-slate-200/80 py-2.5 px-1"><p id="cdSeconds" class="text-lg sm:text-xl font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] font-medium text-slate-500">Detik</p></div>
        </div>
      </div>

      <div id="statusGateInfoBox" class="mt-5 rounded-xl bg-slate-50 border border-slate-200/80 px-4 py-3 text-xs text-slate-600 text-left space-y-1"></div>

      <div id="statusGateActions" class="mt-5 flex justify-center">
        <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition">
          <span>Cek Ulang Status</span>
        </button>
      </div>
    </section>

    <!-- KARTU 3: VERIFIKASI LOKASI GPS -->
    <section id="gpsCard" class="hidden bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-5">
      <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2 text-gray-800 font-semibold text-sm">
          <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" /></svg>
          <span>Verifikasi Lokasi GPS</span>
        </div>
        <span id="radiusHeaderLabel" class="text-[11px] font-medium text-slate-400">Radius 100m</span>
      </div>

      <div class="relative z-0 isolate w-full h-[280px] sm:h-[320px] rounded-xl border border-slate-200 overflow-hidden bg-slate-100">
        <div id="map" class="w-full h-full"></div>

        <div class="absolute top-2.5 right-2.5 z-[400] inline-flex items-center gap-0.5 rounded-xl bg-white/95 backdrop-blur-sm p-1 shadow-md border border-slate-200/80">
          <button type="button" id="btnMapStreet" class="px-2.5 py-1.5 text-[11px] font-semibold rounded-lg bg-emerald-600 text-white shadow-sm transition">Peta</button>
          <button type="button" id="btnMapSatellite" class="px-2.5 py-1.5 text-[11px] font-semibold rounded-lg text-slate-600 hover:bg-slate-100 transition">Satelit</button>
        </div>

        <div class="absolute bottom-2.5 left-2.5 z-[400] inline-flex items-center gap-2.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm shadow-sm border border-slate-200/80 text-[10px] font-medium text-slate-700 pointer-events-none">
          <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span>Posisi Anda</span>
          <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-600"></span>Titik Lokasi</span>
        </div>

        <button type="button" id="recenterMapBtn" title="Pusatkan Peta" class="absolute bottom-7 right-2.5 z-[400] w-9 h-9 rounded-xl bg-white/95 backdrop-blur-sm shadow-md border border-slate-200/80 text-slate-700 hover:text-emerald-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v3m0 14v3m10-10h-3M5 12H2" /></svg>
        </button>
      </div>

      <div class="flex justify-center mt-4 mb-3.5">
        <span id="radiusBadge" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
          <span class="relative flex h-2.5 w-2.5">
            <span id="radiusPing" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span id="radiusDot" class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-600"></span>
          </span>
          <span id="radiusText">Mendeteksi lokasi...</span>
        </span>
      </div>

      <div class="grid grid-cols-3 gap-2 mb-3">
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-2.5 text-center">
          <p class="text-[11px] text-slate-500 mb-0.5">Jarak</p>
          <p id="distanceVal" class="text-sm font-bold text-slate-800 tabular-nums">-</p>
        </div>
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-2.5 text-center">
          <p class="text-[11px] text-slate-500 mb-0.5">Radius</p>
          <p id="radiusInfoVal" class="text-sm font-bold text-slate-800 tabular-nums">100 m</p>
        </div>
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-2.5 text-center">
          <p class="text-[11px] text-slate-500 mb-0.5">Akurasi</p>
          <p id="accuracyVal" class="text-sm font-bold text-slate-800 tabular-nums">-</p>
        </div>
      </div>

      <p id="coordsVal" class="text-center text-[11px] text-slate-400 font-mono tabular-nums mb-3.5">Koordinat: -</p>

      <button type="button" id="refreshLocationBtn" class="w-full py-2.5 px-4 rounded-xl border border-emerald-600/60 text-emerald-700 hover:bg-emerald-50 transition flex items-center justify-center gap-2 text-xs sm:text-sm font-semibold">
        <svg id="refreshLocIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
        <span id="refreshLocText">Refresh Lokasi GPS</span>
      </button>
    </section>

    <!-- KARTU 4: FORMULIR KEHADIRAN -->
    <form id="attendanceForm" class="hidden bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-5 space-y-5" novalidate>

      <!-- 1. INPUT NIP (LOOKUP MYSQL) -->
      <div>
        <div class="flex flex-wrap items-center justify-between gap-1 mb-1.5">
          <label for="nipInput" class="text-xs sm:text-sm font-semibold text-gray-700">
            NIP <span class="text-red-500">*</span>
            <span class="text-xs font-normal text-gray-400">(18 digit)</span>
          </label>
          <span id="nipStatus" class="text-[11px] sm:text-xs font-medium text-gray-400">Masukkan 18 digit NIP</span>
        </div>
        <div class="flex gap-2">
          <input type="text" id="nipInput" name="nip" maxlength="18" placeholder="Masukkan 18 digit NIP" class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition font-mono" required />
          <button type="button" id="lookupNipBtn" class="px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition flex items-center gap-1.5 flex-shrink-0">
            <span>Cari</span>
          </button>
        </div>
      </div>

      <!-- 2. DATA PEGAWAI READ-ONLY -->
      <div class="rounded-xl bg-gray-50 border border-gray-200/90 p-4 space-y-3">
        <div class="flex items-center justify-between border-b border-gray-200/70 pb-2">
          <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Data Pegawai (Otomatis)</span>
          <span id="employeeBadge" class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Belum Terverifikasi</span>
        </div>

        <p id="employeeEmptyNotice" class="text-xs text-amber-700 bg-amber-50 border border-amber-200/80 rounded-lg px-3 py-2">
          Ketik 18 digit NIP Anda untuk mengambil data Nama, Jabatan, dan Satuan Kerja dari database.
        </p>

        <div class="space-y-2.5">
          <div>
            <p class="text-[11px] font-medium text-gray-500">Nama Lengkap</p>
            <p id="displayNama" class="text-sm font-semibold text-gray-800">-</p>
          </div>
          <div>
            <p class="text-[11px] font-medium text-gray-500">Jabatan</p>
            <p id="displayJabatan" class="text-sm font-semibold text-gray-800">-</p>
          </div>
          <div>
            <p class="text-[11px] font-medium text-gray-500">Satuan Kerja</p>
            <p id="displaySatker" class="text-sm font-semibold text-gray-800">-</p>
          </div>
        </div>
      </div>

      <!-- 3. FOTO KEHADIRAN -->
      <div id="photoFormSection" class="pt-1">
        <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Foto Kehadiran <span class="text-red-500">*</span></label>
        <input type="file" id="uploadPhotoInput" accept="image/*" class="hidden" />

        <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 sm:p-6 text-center bg-gray-50/50">
          <div id="cameraInitialState" class="flex flex-col items-center">
            <p class="text-sm font-semibold text-gray-800">Ambil atau Upload Foto Kehadiran</p>
            <p class="text-xs text-gray-500 mt-1 mb-4 max-w-xs">Foto kamera langsung diberi tag lokasi &amp; waktu otomatis. Upload foto dari galeri disimpan tanpa tag.</p>
            <div class="flex flex-wrap items-center justify-center gap-2.5">
              <button type="button" id="openCameraBtn" class="px-4 py-2.5 rounded-lg bg-[#007A4D] hover:bg-[#005C3A] text-white text-xs sm:text-sm font-semibold shadow-sm transition">Buka Kamera</button>
              <button type="button" id="uploadPhotoBtn" class="px-4 py-2.5 rounded-lg border border-emerald-600 text-emerald-700 bg-white hover:bg-emerald-50 text-xs sm:text-sm font-semibold transition">Upload Foto</button>
            </div>
          </div>

          <div id="cameraLiveState" class="hidden flex-col items-center">
            <div class="relative w-full max-w-sm aspect-[4/3] rounded-lg overflow-hidden bg-black mb-3 shadow">
              <video id="cameraVideo" autoplay playsinline muted class="w-full h-full object-cover transform scale-x-[-1]"></video>
              <div id="cameraModeBadge" class="absolute top-2 left-2 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-xs text-white text-[10px] font-semibold">
                Kamera Depan
              </div>
              <button type="button" id="switchCameraBtn" title="Ganti Kamera Depan / Belakang" class="absolute top-2 right-2 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-black/60 hover:bg-black/80 backdrop-blur-xs text-white text-[11px] font-semibold transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Putar</span>
              </button>
              <div id="cameraLoadingOverlay" class="absolute inset-0 bg-black/75 text-white flex items-center justify-center text-xs">Memuat kamera...</div>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2">
              <button type="button" id="capturePhotoBtn" disabled class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs sm:text-sm font-semibold">Ambil Foto</button>
              <button type="button" id="toggleFacingBtn" class="px-3.5 py-2 rounded-lg border border-emerald-600/60 bg-white hover:bg-emerald-50 text-emerald-700 text-xs sm:text-sm font-semibold">Kamera Belakang</button>
              <button type="button" id="cancelCameraBtn" class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 text-xs sm:text-sm font-medium">Batal</button>
            </div>
          </div>

          <div id="cameraFallbackState" class="hidden flex-col items-center">
            <p class="text-xs sm:text-sm font-semibold text-gray-800">Akses Kamera Tidak Tersedia</p>
            <p class="text-xs text-gray-500 mt-1 mb-3.5 max-w-xs">Izin kamera ditolak atau tidak tersedia pada browser ini. Silakan gunakan Upload Foto.</p>
            <div class="flex flex-wrap items-center justify-center gap-2">
              <button type="button" id="fallbackUploadBtn" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs sm:text-sm font-semibold">Upload Foto</button>
              <button type="button" id="retryCameraBtn" class="px-3.5 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 text-xs sm:text-sm font-medium">Coba Lagi</button>
            </div>
          </div>

          <div id="cameraCapturedState" class="hidden flex-col items-center">
            <div id="capturedPhotoFrame" class="relative w-full max-w-sm aspect-[4/3] rounded-lg overflow-hidden border border-emerald-200 shadow-sm mb-3 bg-black">
              <img id="capturedPhotoImg" alt="Preview Foto Kehadiran" class="w-full h-full object-cover mx-auto" />
            </div>
            <div id="photoMetaContainer" class="hidden flex-wrap items-center justify-center gap-1.5 mb-3 text-[11px]">
              <span id="photoMetaTime" class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 border border-gray-200 font-medium"></span>
              <span id="photoMetaLoc" class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium"></span>
            </div>
            <button type="button" id="retakePhotoBtn" class="px-4 py-2 rounded-lg border border-emerald-600/60 text-emerald-700 hover:bg-emerald-50 text-xs sm:text-sm font-semibold">Ganti / Ambil Ulang Foto</button>
          </div>

          <canvas id="photoCaptureCanvas" class="hidden"></canvas>
        </div>
      </div>

      <!-- 4. TANDA TANGAN -->
      <div class="pt-1">
        <div class="flex items-center justify-between mb-2">
          <label class="text-xs sm:text-sm font-semibold text-gray-700">Tanda Tangan <span class="text-red-500">*</span></label>
          <button type="button" id="clearSignatureBtn" class="px-2.5 py-1 rounded-md border border-red-300 text-red-600 hover:bg-red-50 text-xs font-medium">Clear</button>
        </div>
        <div class="relative w-full h-40 sm:h-44 border-2 border-dashed border-gray-300 rounded-xl bg-white overflow-hidden">
          <div id="signaturePlaceholder" class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-gray-400 select-none">
            <span class="text-xs">Tanda tangan di area ini</span>
          </div>
          <canvas id="signatureCanvas" class="w-full h-full block cursor-crosshair"></canvas>
        </div>
      </div>

      <!-- 5. SUBMIT -->
      <div class="pt-2">
        <button type="submit" id="submitBtn" class="w-full py-3 px-4 rounded-xl bg-[#007A4D] hover:bg-[#005C3A] disabled:opacity-50 text-white font-semibold text-sm shadow-sm transition">
          Simpan Absensi
        </button>
      </div>
    </form>
  </main>

  <!-- TOAST -->
  <div id="toastContainer" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 w-[92%] max-w-md pointer-events-none hidden">
    <div id="toastBox" class="pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-sm font-medium text-white bg-gray-900 animate-fade-slide-up">
      <span id="toastMessage"></span>
    </div>
  </div>

  <!-- MODAL BERHASIL -->
  <div id="successModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto animate-fade-slide-up">
      <div class="bg-emerald-600 text-white px-5 py-4 text-center rounded-t-2xl">
        <h3 class="text-lg font-bold">Absensi Berhasil Disimpan!</h3>
        <p id="modalTimestamp" class="text-xs text-emerald-100 mt-0.5"></p>
      </div>
      <div class="p-5 space-y-3 text-xs sm:text-sm">
        <div class="bg-gray-50 rounded-xl p-3.5 space-y-2 border border-gray-100">
          <div class="flex justify-between gap-2"><span class="text-gray-500">NIP</span><span id="summaryNip" class="font-semibold text-gray-800"></span></div>
          <div class="flex justify-between gap-2"><span class="text-gray-500">Nama</span><span id="summaryNama" class="font-semibold text-gray-800 text-right"></span></div>
          <div class="flex justify-between gap-2"><span class="text-gray-500">Jabatan</span><span id="summaryJabatan" class="font-semibold text-gray-800 text-right"></span></div>
          <div class="flex justify-between gap-2"><span class="text-gray-500">Satuan Kerja</span><span id="summarySatker" class="font-semibold text-gray-800 text-right"></span></div>
          <div class="flex justify-between gap-2"><span class="text-gray-500">Lokasi</span><span id="summaryLokasi" class="font-semibold text-emerald-700 text-right"></span></div>
        </div>
        <button type="button" onclick="window.location.reload()" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm">Selesai &amp; Tutup</button>
      </div>
    </div>
  </div>

  <script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const BASE_URL = @json(rtrim(url('/'), '/'));
    const SERVER_KEGIATAN = @json($kegiatan);
    const SERVER_LINK_STATE = @json($linkState);

    let toastTimer = null;
    function showToast(message, type = 'info') {
      const container = document.getElementById('toastContainer');
      const box = document.getElementById('toastBox');
      document.getElementById('toastMessage').textContent = message;
      box.className = 'pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-sm font-medium text-white animate-fade-slide-up ';
      if (type === 'success') box.className += 'bg-emerald-700';
      else if (type === 'error') box.className += 'bg-red-600';
      else box.className += 'bg-gray-900';
      container.classList.remove('hidden');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => container.classList.add('hidden'), 3500);
    }

    function formatDateId(dateStr) {
      if (!dateStr) return '-';
      const parts = String(dateStr).slice(0, 10).split('-');
      return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : dateStr;
    }

    function formatTimeHHMM(timeStr) {
      return String(timeStr || '').slice(0, 5);
    }

    function parseLocalDateTime(dateStr, timeStr) {
      if (!dateStr || !timeStr) return null;
      const [y, m, d] = String(dateStr).slice(0, 10).split('-').map(Number);
      const [hh, mm] = String(timeStr).slice(0, 5).split(':').map(Number);
      if ([y, m, d, hh, mm].some(isNaN)) return null;
      return new Date(y, m - 1, d, hh, mm, 0);
    }

    // =========================================================
    // 1. STATUS LINK & GPS
    // =========================================================
    let TARGET_LAT = SERVER_KEGIATAN ? Number(SERVER_KEGIATAN.lat) : -7.6051;
    let TARGET_LNG = SERVER_KEGIATAN ? Number(SERVER_KEGIATAN.lng) : 111.9035;
    let MAX_RADIUS_METERS = SERVER_KEGIATAN ? Number(SERVER_KEGIATAN.radius) : 100;
    let currentLat = TARGET_LAT;
    let currentLng = TARGET_LNG;
    let currentDistance = 0;
    let map, userMarker, targetMarker, radiusCircle, streetLayer, satelliteLayer;

    function calculateDistanceMeters(lat1, lon1, lat2, lon2) {
      const R = 6371e3;
      const toRad = (deg) => (deg * Math.PI) / 180;
      const dLat = toRad(lat2 - lat1);
      const dLon = toRad(lon2 - lon1);
      const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
      return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }

    function updateGpsUI(lat, lng, distance, accuracy) {
      currentLat = lat;
      currentLng = lng;
      currentDistance = distance;
      if (userMarker) userMarker.setLatLng([lat, lng]);
      if (map) map.flyTo([lat, lng], 17, { animate: true, duration: 0.5 });

      document.getElementById('distanceVal').textContent = `${distance} m`;
      document.getElementById('accuracyVal').textContent = `±${accuracy} m`;
      document.getElementById('coordsVal').textContent = `Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;

      const badge = document.getElementById('radiusBadge');
      const ping = document.getElementById('radiusPing');
      const dot = document.getElementById('radiusDot');
      const text = document.getElementById('radiusText');

      if (distance <= MAX_RADIUS_METERS) {
        badge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80';
        ping.className = 'animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75';
        dot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-600';
        text.textContent = 'Dalam Radius Absensi';
      } else {
        badge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200/80';
        ping.className = 'animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75';
        dot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-red-600';
        text.textContent = 'Di Luar Radius Absensi';
      }
    }

    function initMap() {
      map = L.map('map', { center: [TARGET_LAT, TARGET_LNG], zoom: 17 });
      streetLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri', maxZoom: 19
      });
      const esriImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri', maxZoom: 19
      });
      const esriLabels = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Labels &copy; Esri', maxZoom: 19
      });
      satelliteLayer = L.layerGroup([esriImagery, esriLabels]);
      streetLayer.addTo(map);

      radiusCircle = L.circle([TARGET_LAT, TARGET_LNG], {
        color: '#059669', weight: 2, dashArray: '6, 6', fillColor: '#10b981', fillOpacity: 0.12, radius: MAX_RADIUS_METERS
      }).addTo(map);

      targetMarker = L.marker([TARGET_LAT, TARGET_LNG]).addTo(map).bindPopup(SERVER_KEGIATAN ? SERVER_KEGIATAN.lokasi : 'Titik Absensi');
      const userIcon = L.divIcon({
        className: 'custom-leaflet-icon',
        html: `<div class="relative flex items-center justify-center w-6 h-6"><span class="animate-ping absolute inline-flex h-6 w-6 rounded-full bg-blue-400 opacity-60"></span><span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-blue-600 border-2 border-white shadow-md"></span></div>`,
        iconSize: [24, 24], iconAnchor: [12, 12]
      });
      userMarker = L.marker([currentLat, currentLng], { icon: userIcon, zIndexOffset: 500 }).addTo(map);

      document.getElementById('btnMapStreet').addEventListener('click', () => {
        if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);
        if (!map.hasLayer(streetLayer)) streetLayer.addTo(map);
        document.getElementById('btnMapStreet').className = 'px-2.5 py-1.5 text-[11px] font-semibold rounded-lg bg-emerald-600 text-white shadow-sm transition';
        document.getElementById('btnMapSatellite').className = 'px-2.5 py-1.5 text-[11px] font-semibold rounded-lg text-slate-600 hover:bg-slate-100 transition';
      });
      document.getElementById('btnMapSatellite').addEventListener('click', () => {
        if (map.hasLayer(streetLayer)) map.removeLayer(streetLayer);
        if (!map.hasLayer(satelliteLayer)) satelliteLayer.addTo(map);
        document.getElementById('btnMapSatellite').className = 'px-2.5 py-1.5 text-[11px] font-semibold rounded-lg bg-emerald-600 text-white shadow-sm transition';
        document.getElementById('btnMapStreet').className = 'px-2.5 py-1.5 text-[11px] font-semibold rounded-lg text-slate-600 hover:bg-slate-100 transition';
      });
      document.getElementById('recenterMapBtn').addEventListener('click', () => {
        map.fitBounds(radiusCircle.getBounds().extend([currentLat, currentLng]), { padding: [24, 24], maxZoom: 17 });
      });

      setTimeout(() => map.invalidateSize(), 150);
      detectLocation(false);
    }

    function detectLocation(showMsg = true) {
      const icon = document.getElementById('refreshLocIcon');
      icon.classList.add('animate-spin');
      if ('geolocation' in navigator) {
        navigator.geolocation.getCurrentPosition(
          (pos) => {
            const { latitude, longitude, accuracy } = pos.coords;
            const dist = calculateDistanceMeters(TARGET_LAT, TARGET_LNG, latitude, longitude);
            updateGpsUI(latitude, longitude, dist, Math.round(accuracy));
            icon.classList.remove('animate-spin');
            if (showMsg) showToast('Lokasi GPS aktual diperbarui', 'success');
          },
          () => {
            updateGpsUI(TARGET_LAT, TARGET_LNG, 0, 10);
            icon.classList.remove('animate-spin');
            if (showMsg) showToast('Izin GPS tidak aktif, menggunakan titik default', 'info');
          },
          { enableHighAccuracy: true, timeout: 6000 }
        );
      } else {
        updateGpsUI(TARGET_LAT, TARGET_LNG, 0, 10);
        icon.classList.remove('animate-spin');
      }
    }

    document.getElementById('refreshLocationBtn').addEventListener('click', () => detectLocation(true));

    function initPageState() {
      const heroCard = document.getElementById('heroCard');
      const heroBadge = document.getElementById('heroStatusBadge');
      const detailCard = document.getElementById('detailKegiatanCard');
      const gateCard = document.getElementById('statusGateCard');
      const gpsCard = document.getElementById('gpsCard');
      const formEl = document.getElementById('attendanceForm');

      if (!SERVER_KEGIATAN || SERVER_LINK_STATE === 'NOT_FOUND') {
        heroCard.className = 'bg-gradient-to-br from-slate-700 to-slate-900 rounded-xl shadow-md px-6 py-6 text-center text-white';
        heroBadge.textContent = 'Link Tidak Valid';
        document.getElementById('heroTitle').textContent = 'Kegiatan Tidak Ditemukan';
        document.getElementById('heroSubtitle').textContent = 'Periksa kembali tautan atau QR Code kegiatan';
        detailCard.classList.add('hidden');
        document.getElementById('statusGatePill').textContent = 'Tautan Tidak Valid';
        document.getElementById('statusGateTitle').textContent = 'Kegiatan Tidak Ditemukan';
        document.getElementById('statusGateDesc').textContent = 'Kegiatan ini tidak terdaftar atau telah dihapus oleh admin.';
        document.getElementById('statusGateInfoBox').innerHTML = `<p>Silakan hubungi panitia kegiatan untuk mendapatkan tautan yang benar.</p>`;
        document.getElementById('statusGateActions').classList.add('hidden');
        gateCard.classList.remove('hidden');
        return;
      }

      document.getElementById('heroTitle').textContent = SERVER_KEGIATAN.nama;
      document.getElementById('heroSubtitle').textContent = SERVER_KEGIATAN.keterangan || 'Silakan isi data kehadiran dengan benar';
      document.getElementById('detailTanggal').textContent = formatDateId(SERVER_KEGIATAN.tanggal);
      document.getElementById('detailWaktu').textContent = `${formatTimeHHMM(SERVER_KEGIATAN.jam_mulai)} - ${formatTimeHHMM(SERVER_KEGIATAN.jam_selesai)} WIB`;
      document.getElementById('detailLokasi').textContent = SERVER_KEGIATAN.lokasi;

      if (SERVER_LINK_STATE === 'UPCOMING') {
        heroCard.className = 'bg-gradient-to-br from-blue-700 to-emerald-800 rounded-xl shadow-md px-6 py-6 text-center text-white';
        heroBadge.textContent = 'Belum Dimulai';
        document.getElementById('statusGatePill').className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 mb-3';
        document.getElementById('statusGatePill').textContent = 'Absensi Belum Dibuka';
        document.getElementById('statusGateTitle').textContent = 'Kegiatan Belum Dimulai';
        document.getElementById('statusGateDesc').textContent = 'Formulir absensi akan dibuka otomatis sesuai jadwal kegiatan.';
        document.getElementById('statusGateInfoBox').innerHTML = `<p><strong>Jadwal Buka:</strong> ${formatDateId(SERVER_KEGIATAN.tanggal)} pukul ${formatTimeHHMM(SERVER_KEGIATAN.jam_mulai)} WIB</p>`;
        const startDt = parseLocalDateTime(SERVER_KEGIATAN.tanggal, SERVER_KEGIATAN.jam_mulai);
        if (startDt && startDt > new Date()) {
          document.getElementById('countdownWrap').classList.remove('hidden');
          setInterval(() => {
            const diff = startDt.getTime() - Date.now();
            if (diff <= 0) { window.location.reload(); return; }
            const s = Math.floor(diff / 1000);
            const pad = (n) => String(n).padStart(2, '0');
            document.getElementById('cdDays').textContent = pad(Math.floor(s / 86400));
            document.getElementById('cdHours').textContent = pad(Math.floor((s % 86400) / 3600));
            document.getElementById('cdMinutes').textContent = pad(Math.floor((s % 3600) / 60));
            document.getElementById('cdSeconds').textContent = pad(s % 60);
          }, 1000);
        }
        gateCard.classList.remove('hidden');
        return;
      }

      if (SERVER_LINK_STATE === 'ENDED') {
        heroCard.className = 'bg-gradient-to-br from-slate-700 to-slate-800 rounded-xl shadow-md px-6 py-6 text-center text-white';
        heroBadge.textContent = 'Absensi Ditutup';
        document.getElementById('statusGatePill').className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 mb-3';
        document.getElementById('statusGatePill').textContent = 'Kegiatan Sudah Selesai';
        document.getElementById('statusGateTitle').textContent = 'Waktu Absensi Telah Berakhir';
        document.getElementById('statusGateDesc').textContent = 'Pengisian daftar hadir untuk kegiatan ini sudah ditutup.';
        document.getElementById('statusGateInfoBox').innerHTML = `<p><strong>Ditutup Pada:</strong> ${formatDateId(SERVER_KEGIATAN.tanggal)} pukul ${formatTimeHHMM(SERVER_KEGIATAN.jam_selesai)} WIB</p>`;
        document.getElementById('statusGateActions').classList.add('hidden');
        gateCard.classList.remove('hidden');
        return;
      }

      // ACTIVE
      heroBadge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span> Absensi Dibuka`;
      document.getElementById('radiusHeaderLabel').textContent = `Radius ${MAX_RADIUS_METERS}m`;
      document.getElementById('radiusInfoVal').textContent = `${MAX_RADIUS_METERS} m`;

      if (SERVER_KEGIATAN.validasi_gps) {
        gpsCard.classList.remove('hidden');
        initMap();
      }
      if (!SERVER_KEGIATAN.aktif_foto) {
        document.getElementById('photoFormSection').classList.add('hidden');
      }
      formEl.classList.remove('hidden');
      setTimeout(() => resizeSignatureCanvas(), 120);
    }

    // =========================================================
    // 2. LOOKUP NIP KE API MYSQL LARAVEL
    // =========================================================
    const nipInput = document.getElementById('nipInput');
    const nipStatus = document.getElementById('nipStatus');
    const employeeBadge = document.getElementById('employeeBadge');
    const employeeEmptyNotice = document.getElementById('employeeEmptyNotice');
    let currentEmployee = null;

    async function lookupNip(showFeedback = false) {
      const nip = nipInput.value.replace(/\D/g, '').trim();
      if (nip.length < 18) {
        currentEmployee = null;
        document.getElementById('displayNama').textContent = '-';
        document.getElementById('displayJabatan').textContent = '-';
        document.getElementById('displaySatker').textContent = '-';
        nipStatus.textContent = nip.length === 0 ? 'Masukkan 18 digit NIP' : `${nip.length}/18 digit`;
        nipStatus.className = 'text-[11px] sm:text-xs font-medium text-amber-600';
        employeeBadge.textContent = 'Belum Terverifikasi';
        employeeBadge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700';
        employeeEmptyNotice.classList.remove('hidden');
        return;
      }

      nipStatus.textContent = 'Mencari di database...';
      try {
        const res = await fetch(`${BASE_URL}/api/pegawai/lookup/${encodeURIComponent(nip)}`, { headers: { Accept: 'application/json' } });
        const json = await res.json();
        if (!res.ok || !json.found) throw new Error(json.message || 'NIP tidak terdaftar');

        currentEmployee = json.data;
        document.getElementById('displayNama').textContent = json.data.nama;
        document.getElementById('displayJabatan').textContent = json.data.jabatan;
        document.getElementById('displaySatker').textContent = json.data.satker;
        nipStatus.textContent = 'Data ditemukan & terisi otomatis';
        nipStatus.className = 'text-[11px] sm:text-xs font-medium text-emerald-600';
        employeeBadge.textContent = 'Terverifikasi';
        employeeBadge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700';
        employeeEmptyNotice.classList.add('hidden');
        if (photoMethod === 'Selfie GPS') renderSelfieWatermark();
        if (showFeedback) showToast(`Pegawai ${json.data.nama} ditemukan`, 'success');
      } catch (err) {
        currentEmployee = null;
        document.getElementById('displayNama').textContent = '-';
        document.getElementById('displayJabatan').textContent = '-';
        document.getElementById('displaySatker').textContent = '-';
        nipStatus.textContent = 'NIP tidak terdaftar di data pegawai';
        nipStatus.className = 'text-[11px] sm:text-xs font-medium text-red-600';
        employeeBadge.textContent = 'Tidak Ditemukan';
        employeeBadge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700';
        employeeEmptyNotice.classList.remove('hidden');
        if (showFeedback) showToast(err.message, 'error');
      }
    }

    nipInput.addEventListener('input', () => {
      nipInput.value = nipInput.value.replace(/\D/g, '');
      lookupNip(false);
    });
    document.getElementById('lookupNipBtn').addEventListener('click', () => lookupNip(true));

    // =========================================================
    // 3. KAMERA DEPAN/BELAKANG (WYSIWYG 4:3) & UPLOAD FOTO
    // =========================================================
    const cameraInitialState = document.getElementById('cameraInitialState');
    const cameraLiveState = document.getElementById('cameraLiveState');
    const cameraFallbackState = document.getElementById('cameraFallbackState');
    const cameraCapturedState = document.getElementById('cameraCapturedState');
    const cameraVideo = document.getElementById('cameraVideo');
    const capturePhotoBtn = document.getElementById('capturePhotoBtn');
    const photoCaptureCanvas = document.getElementById('photoCaptureCanvas');
    const uploadPhotoInput = document.getElementById('uploadPhotoInput');
    const photoMetaContainer = document.getElementById('photoMetaContainer');
    const capturedPhotoFrame = document.getElementById('capturedPhotoFrame');
    const capturedPhotoImg = document.getElementById('capturedPhotoImg');
    const cameraModeBadge = document.getElementById('cameraModeBadge');
    const toggleFacingBtn = document.getElementById('toggleFacingBtn');
    let cameraStream = null;
    let capturedPhotoDataUrl = null;
    let photoMethod = 'Tanpa Foto';
    let currentFacingMode = 'user';
    let lastSelfieRawCanvas = null;
    let lastSelfieMeta = null;

    function setCameraView(activeEl) {
      [cameraInitialState, cameraLiveState, cameraFallbackState, cameraCapturedState].forEach((el) => {
        el.classList.toggle('hidden', el !== activeEl);
        el.classList.toggle('flex', el === activeEl);
      });
    }

    function updateCameraFacingUI() {
      const isFront = currentFacingMode === 'user';
      cameraVideo.classList.toggle('scale-x-[-1]', isFront);
      cameraModeBadge.textContent = isFront ? 'Kamera Depan' : 'Kamera Belakang';
      toggleFacingBtn.textContent = isFront ? 'Kamera Belakang' : 'Kamera Depan';
    }

    function stopCameraStream() {
      if (cameraStream) {
        cameraStream.getTracks().forEach((t) => t.stop());
        cameraStream = null;
      }
      cameraVideo.srcObject = null;
    }

    function getWibTimestamp() {
      const now = new Date();
      const pad = (n) => String(n).padStart(2, '0');
      return `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()} • ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`;
    }

    async function startCamera(facingMode = currentFacingMode) {
      try {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) throw new Error('No camera');
        stopCameraStream();
        currentFacingMode = facingMode;
        updateCameraFacingUI();

        capturePhotoBtn.disabled = true;
        document.getElementById('cameraLoadingOverlay').classList.remove('hidden');
        setCameraView(cameraLiveState);

        try {
          cameraStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: currentFacingMode }, width: { ideal: 1280 }, height: { ideal: 960 } },
            audio: false
          });
        } catch (errFacing) {
          cameraStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
        }

        cameraVideo.srcObject = cameraStream;
        await new Promise((r) => { if (cameraVideo.readyState >= 1) r(); else cameraVideo.onloadedmetadata = r; });
        await cameraVideo.play();

        const waitFrame = () => {
          if (cameraVideo.readyState >= 2 && cameraVideo.videoWidth > 0) {
            document.getElementById('cameraLoadingOverlay').classList.add('hidden');
            capturePhotoBtn.disabled = false;
          } else if (cameraStream) requestAnimationFrame(waitFrame);
        };
        requestAnimationFrame(waitFrame);
      } catch (e) {
        stopCameraStream();
        setCameraView(cameraFallbackState);
      }
    }

    function switchCameraFacing() {
      const nextMode = currentFacingMode === 'user' ? 'environment' : 'user';
      startCamera(nextMode);
    }

    document.getElementById('openCameraBtn').addEventListener('click', () => startCamera(currentFacingMode));
    document.getElementById('retryCameraBtn').addEventListener('click', () => startCamera(currentFacingMode));
    document.getElementById('switchCameraBtn').addEventListener('click', switchCameraFacing);
    toggleFacingBtn.addEventListener('click', switchCameraFacing);
    document.getElementById('uploadPhotoBtn').addEventListener('click', () => uploadPhotoInput.click());
    document.getElementById('fallbackUploadBtn').addEventListener('click', () => uploadPhotoInput.click());
    document.getElementById('cancelCameraBtn').addEventListener('click', () => { stopCameraStream(); setCameraView(cameraInitialState); });
    document.getElementById('retakePhotoBtn').addEventListener('click', () => {
      capturedPhotoDataUrl = null;
      photoMethod = 'Tanpa Foto';
      lastSelfieRawCanvas = null;
      lastSelfieMeta = null;
      setCameraView(cameraInitialState);
    });

    function renderSelfieWatermark() {
      if (photoMethod !== 'Selfie GPS' || !lastSelfieRawCanvas || !lastSelfieMeta) return;

      const outW = lastSelfieRawCanvas.width;
      const outH = lastSelfieRawCanvas.height;
      photoCaptureCanvas.width = outW;
      photoCaptureCanvas.height = outH;
      const ctx = photoCaptureCanvas.getContext('2d');

      ctx.drawImage(lastSelfieRawCanvas, 0, 0, outW, outH);

      const { timeText, locName, lat, lng, distance } = lastSelfieMeta;
      const nipVal = currentEmployee ? currentEmployee.nip : (nipInput.value.replace(/\D/g, '').trim() || '-');
      const namaVal = currentEmployee ? currentEmployee.nama : 'Nama Pegawai';
      const empText = `${nipVal} - ${namaVal}`;
      const locText = `${locName} • ${lat.toFixed(5)}, ${lng.toFixed(5)} (${distance}m)`;

      const fs = Math.max(20, Math.round(outW * 0.022));
      const padX = Math.round(outW * 0.03);
      const barH = Math.round(fs * 5.2);
      ctx.fillStyle = 'rgba(0,0,0,0.72)';
      ctx.fillRect(0, outH - barH, outW, barH);
      ctx.fillStyle = '#10b981';
      ctx.fillRect(padX, outH - barH + 12, 6, barH - 24);
      ctx.fillStyle = '#ffffff';
      ctx.font = `700 ${fs}px Inter, sans-serif`;
      ctx.fillText(empText, padX + 18, outH - barH + fs * 1.6);
      ctx.fillStyle = '#d1fae5';
      ctx.font = `600 ${Math.round(fs * 0.92)}px Inter, sans-serif`;
      ctx.fillText(`🕒 ${timeText}`, padX + 18, outH - barH + fs * 3.0);
      ctx.fillStyle = '#f3f4f6';
      ctx.fillText(`📍 ${locText}`, padX + 18, outH - barH + fs * 4.3);

      capturedPhotoDataUrl = photoCaptureCanvas.toDataURL('image/jpeg', 0.9);
      capturedPhotoImg.src = capturedPhotoDataUrl;
    }

    uploadPhotoInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        stopCameraStream();
        capturedPhotoDataUrl = ev.target.result;
        photoMethod = 'Upload Foto';
        lastSelfieRawCanvas = null;
        lastSelfieMeta = null;
        capturedPhotoFrame.className = 'relative w-full max-w-sm rounded-lg overflow-hidden border border-emerald-200 shadow-sm mb-3 bg-black';
        capturedPhotoImg.className = 'w-full max-h-72 object-contain mx-auto';
        capturedPhotoImg.src = capturedPhotoDataUrl;
        photoMetaContainer.classList.add('hidden');
        photoMetaContainer.classList.remove('flex');
        setCameraView(cameraCapturedState);
        showToast('Foto berhasil diupload', 'success');
      };
      reader.readAsDataURL(file);
      uploadPhotoInput.value = '';
    });

    capturePhotoBtn.addEventListener('click', () => {
      if (cameraVideo.readyState < 2 || cameraVideo.videoWidth === 0) return;

      const vw = cameraVideo.videoWidth;
      const vh = cameraVideo.videoHeight;
      const displayW = cameraVideo.clientWidth || 4;
      const displayH = cameraVideo.clientHeight || 3;
      const targetRatio = displayW / displayH;
      const videoRatio = vw / vh;

      let sx = 0, sy = 0, sw = vw, sh = vh;
      if (videoRatio > targetRatio) {
        sw = vh * targetRatio;
        sx = (vw - sw) / 2;
      } else {
        sh = vw / targetRatio;
        sy = (vh - sh) / 2;
      }

      const outW = 1200;
      const outH = Math.round(outW / targetRatio);

      const rawCanvas = document.createElement('canvas');
      rawCanvas.width = outW;
      rawCanvas.height = outH;
      const rawCtx = rawCanvas.getContext('2d');
      rawCtx.save();
      if (currentFacingMode === 'user') {
        rawCtx.translate(outW, 0);
        rawCtx.scale(-1, 1);
      }
      rawCtx.drawImage(cameraVideo, sx, sy, sw, sh, 0, 0, outW, outH);
      rawCtx.restore();

      const timeText = getWibTimestamp();
      const locName = SERVER_KEGIATAN ? SERVER_KEGIATAN.lokasi : 'Kemenag Kab. Nganjuk';

      lastSelfieRawCanvas = rawCanvas;
      lastSelfieMeta = { timeText, locName, lat: currentLat, lng: currentLng, distance: currentDistance };
      photoMethod = 'Selfie GPS';

      capturedPhotoFrame.className = 'relative w-full max-w-sm aspect-[4/3] rounded-lg overflow-hidden border border-emerald-200 shadow-sm mb-3 bg-black';
      capturedPhotoImg.className = 'w-full h-full object-cover mx-auto';
      renderSelfieWatermark();

      document.getElementById('photoMetaTime').textContent = `🕒 ${timeText}`;
      document.getElementById('photoMetaLoc').textContent = `📍 ${locName}`;
      photoMetaContainer.classList.remove('hidden');
      photoMetaContainer.classList.add('flex');

      stopCameraStream();
      setCameraView(cameraCapturedState);
      showToast('Foto berhasil diambil', 'success');
    });

    // =========================================================
    // 4. KANVAS TANDA TANGAN DIGITAL
    // =========================================================
    const sigCanvas = document.getElementById('signatureCanvas');
    const sigCtx = sigCanvas.getContext('2d');
    let isDrawing = false, hasSignature = false;

    function resizeSignatureCanvas() {
      const rect = sigCanvas.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      const dpr = window.devicePixelRatio || 1;
      const prev = hasSignature ? sigCanvas.toDataURL() : null;
      sigCanvas.width = rect.width * dpr;
      sigCanvas.height = rect.height * dpr;
      sigCtx.scale(dpr, dpr);
      sigCtx.lineCap = 'round';
      sigCtx.lineJoin = 'round';
      sigCtx.lineWidth = 2.5;
      sigCtx.strokeStyle = '#111827';
      if (prev) {
        const img = new Image();
        img.onload = () => sigCtx.drawImage(img, 0, 0, rect.width, rect.height);
        img.src = prev;
      }
    }

    function getPos(e) {
      const r = sigCanvas.getBoundingClientRect();
      const cx = e.touches ? e.touches[0].clientX : e.clientX;
      const cy = e.touches ? e.touches[0].clientY : e.clientY;
      return { x: cx - r.left, y: cy - r.top };
    }

    sigCanvas.addEventListener('mousedown', (e) => { isDrawing = true; hasSignature = true; document.getElementById('signaturePlaceholder').classList.add('hidden'); const p = getPos(e); sigCtx.beginPath(); sigCtx.moveTo(p.x, p.y); });
    sigCanvas.addEventListener('mousemove', (e) => { if (!isDrawing) return; const p = getPos(e); sigCtx.lineTo(p.x, p.y); sigCtx.stroke(); });
    window.addEventListener('mouseup', () => { isDrawing = false; });
    sigCanvas.addEventListener('touchstart', (e) => { e.preventDefault(); isDrawing = true; hasSignature = true; document.getElementById('signaturePlaceholder').classList.add('hidden'); const p = getPos(e); sigCtx.beginPath(); sigCtx.moveTo(p.x, p.y); }, { passive: false });
    sigCanvas.addEventListener('touchmove', (e) => { if (!isDrawing) return; e.preventDefault(); const p = getPos(e); sigCtx.lineTo(p.x, p.y); sigCtx.stroke(); }, { passive: false });
    sigCanvas.addEventListener('touchend', () => { isDrawing = false; });
    document.getElementById('clearSignatureBtn').addEventListener('click', () => {
      const r = sigCanvas.getBoundingClientRect();
      sigCtx.clearRect(0, 0, r.width, r.height);
      hasSignature = false;
      document.getElementById('signaturePlaceholder').classList.remove('hidden');
    });

    // =========================================================
    // 5. SUBMIT ABSENSI KE MYSQL LARAVEL
    // =========================================================
    document.getElementById('attendanceForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!SERVER_KEGIATAN || SERVER_LINK_STATE !== 'ACTIVE') return;
      if (!currentEmployee) return showToast('NIP belum terdaftar atau tidak valid.', 'error');
      if (SERVER_KEGIATAN.aktif_foto && !capturedPhotoDataUrl) return showToast('Foto kehadiran wajib diambil atau diupload.', 'error');
      if (!hasSignature) return showToast('Tanda tangan wajib diisi.', 'error');

      const btn = document.getElementById('submitBtn');
      btn.disabled = true;
      btn.textContent = 'Menyimpan ke Server...';

      try {
        const res = await fetch(`${BASE_URL}/api/absen/${encodeURIComponent(SERVER_KEGIATAN.kode_kegiatan)}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          },
          body: JSON.stringify({
            nip: currentEmployee.nip,
            lat: SERVER_KEGIATAN.validasi_gps ? currentLat : null,
            lng: SERVER_KEGIATAN.validasi_gps ? currentLng : null,
            metode_foto: SERVER_KEGIATAN.aktif_foto ? photoMethod : 'Tanpa Foto',
            foto_base64: SERVER_KEGIATAN.aktif_foto ? capturedPhotoDataUrl : null,
            ttd_base64: sigCanvas.toDataURL('image/png')
          })
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
          throw new Error(firstErr || data.message || 'Gagal menyimpan absensi');
        }

        document.getElementById('modalTimestamp').textContent = getWibTimestamp();
        document.getElementById('summaryNip').textContent = currentEmployee.nip;
        document.getElementById('summaryNama').textContent = currentEmployee.nama;
        document.getElementById('summaryJabatan').textContent = currentEmployee.jabatan;
        document.getElementById('summarySatker').textContent = currentEmployee.satker;
        document.getElementById('summaryLokasi').textContent = SERVER_KEGIATAN.validasi_gps
          ? `${SERVER_KEGIATAN.lokasi} (${currentDistance}m)`
          : `${SERVER_KEGIATAN.lokasi} (GPS Nonaktif)`;

        document.getElementById('successModal').classList.remove('hidden');
        document.getElementById('successModal').classList.add('flex');
      } catch (err) {
        showToast(err.message, 'error');
      } finally {
        btn.disabled = false;
        btn.textContent = 'Simpan Absensi';
      }
    });

    window.addEventListener('load', initPageState);
    window.addEventListener('resize', () => { resizeSignatureCanvas(); if (map) map.invalidateSize(); });
  </script>
</body>
</html>