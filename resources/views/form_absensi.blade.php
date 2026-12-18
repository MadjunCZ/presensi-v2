@php
  $ogTitle = $kegiatan
    ? 'Absensi: ' . $kegiatan->nama
    : 'Form Absensi - Kemenag Kab. Nganjuk';
  $ogTanggal = $kegiatan && $kegiatan->tanggal
    ? \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->translatedFormat('d F Y')
    : '-';
  $ogJam = $kegiatan
    ? substr((string) $kegiatan->jam_mulai, 0, 5) . ' - ' . substr((string) $kegiatan->jam_selesai, 0, 5) . ' WIB'
    : '-';
  $ogDesc = $kegiatan
    ? "🗓️ {$ogTanggal} • 🕒 {$ogJam} • 📍 {$kegiatan->lokasi} — Kantor Kementerian Agama Kab. Nganjuk"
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

  <!-- Open Graph / WhatsApp / Telegram Share Preview -->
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
    body { font-family: 'Inter', system-ui, sans-serif; background-color: #f3f4f6; -webkit-tap-highlight-color: transparent; }
    .leaflet-container { z-index: 10; font-family: 'Inter', system-ui, sans-serif; }
    .custom-leaflet-icon { background: transparent !important; border: none !important; }
    #signatureCanvas { touch-action: none; }
    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-slide-up { animation: fadeSlideUp 0.25s ease-out forwards; }
  </style>
</head>
<body class="min-h-screen text-gray-800 antialiased pb-12">

  <!-- TOP NAVIGATION BAR -->
  <header class="sticky top-0 z-40 bg-[#006840] text-white shadow-md border-b border-yellow-400/30">
    <div class="max-w-5xl mx-auto px-4 py-2.5 flex items-center gap-3">
      <div class="w-8 h-8 flex-shrink-0 flex items-center justify-center">
        <img src="{{ asset('images/logo-kemenag.webp') }}" alt="Logo Kemenag" class="w-8 h-8 object-contain drop-shadow-sm" />
      </div>
      <div class="leading-tight">
        <h1 class="text-sm sm:text-base font-bold tracking-tight">Form Absensi</h1>
        <p class="text-[11px] text-emerald-100/90">Kantor Kementerian Agama Kab. Nganjuk</p>
      </div>
    </div>
  </header>

  <main class="max-w-xl mx-auto px-3 sm:px-4 pt-5 space-y-4">
    <!-- KARTU 1: HERO -->
    <section id="heroCard" class="bg-gradient-to-br from-[#007A4D] to-[#005C3A] rounded-xl shadow-md px-6 py-6 text-center text-white relative overflow-hidden">
      <div class="relative z-10 flex flex-col items-center">
        <div class="w-11 h-11 mb-2.5 flex items-center justify-center">
          <img src="{{ asset('images/logo-kemenag.webp') }}" alt="Logo Kemenag" class="w-11 h-11 object-contain drop-shadow" />
        </div>
        <span id="heroStatusBadge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/15 text-emerald-100 border border-white/20 mb-2"></span>
        <h2 id="heroTitle" class="text-lg sm:text-xl font-bold tracking-wide">Memuat Kegiatan...</h2>
        <p id="heroSubtitle" class="text-xs sm:text-sm text-emerald-100/90 mt-1"></p>
      </div>
    </section>

    <!-- KARTU 2: DETAIL KEGIATAN -->
    <section id="detailKegiatanCard" class="hidden bg-white rounded-xl shadow-sm border border-gray-200/80 border-l-4 border-l-emerald-600 p-4 sm:p-5">
      <div class="flex items-center gap-2 text-emerald-700 font-semibold text-sm mb-3">
        <span>Detail Kegiatan</span>
      </div>
      <ul class="space-y-2 text-xs sm:text-sm text-gray-600">
        <li>🗓️ <span id="detailTanggal">-</span></li>
        <li>🕒 <span id="detailWaktu">-</span></li>
        <li>📍 <span id="detailLokasi">-</span></li>
      </ul>
    </section>

    <!-- KARTU STATUS LINK (BELUM MULAI / SELESAI / TIDAK VALID) -->
    <section id="statusGateCard" class="hidden bg-white rounded-xl shadow-sm border border-gray-200/80 p-6 sm:p-8 text-center animate-fade-slide-up">
      <div id="statusGateIconWrap" class="w-14 h-14 mx-auto mb-3 rounded-2xl flex items-center justify-center text-2xl"></div>
      <span id="statusGatePill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border mb-3"></span>
      <h3 id="statusGateTitle" class="text-lg font-bold text-slate-800"></h3>
      <p id="statusGateDesc" class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-md mx-auto"></p>

      <div id="countdownWrap" class="hidden mt-5 pt-4 border-t border-slate-100">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Absensi Dibuka Dalam</p>
        <div class="grid grid-cols-4 gap-2 max-w-xs mx-auto">
          <div class="rounded-xl bg-slate-50 border border-slate-200 py-2"><p id="cdDays" class="text-lg font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] text-slate-500">Hari</p></div>
          <div class="rounded-xl bg-slate-50 border border-slate-200 py-2"><p id="cdHours" class="text-lg font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] text-slate-500">Jam</p></div>
          <div class="rounded-xl bg-slate-50 border border-slate-200 py-2"><p id="cdMinutes" class="text-lg font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] text-slate-500">Menit</p></div>
          <div class="rounded-xl bg-slate-50 border border-slate-200 py-2"><p id="cdSeconds" class="text-lg font-bold text-emerald-700 tabular-nums">00</p><p class="text-[10px] text-slate-500">Detik</p></div>
        </div>
      </div>
    </section>

    <!-- KARTU 3: VERIFIKASI LOKASI GPS -->
    <section id="gpsCard" class="hidden bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-5">
      <div class="flex items-center justify-between mb-3">
        <span class="text-gray-800 font-semibold text-sm">📍 Verifikasi Lokasi GPS</span>
        <span id="radiusHeaderLabel" class="text-[11px] font-medium text-slate-400">Radius 100m</span>
      </div>
      <div class="relative z-0 isolate w-full h-[260px] sm:h-[300px] rounded-xl border border-slate-200 overflow-hidden bg-slate-100">
        <div id="map" class="w-full h-full"></div>
        <div class="absolute top-2.5 right-2.5 z-[400] inline-flex rounded-xl bg-white/95 p-1 shadow border border-slate-200">
          <button type="button" id="btnMapStreet" class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-emerald-600 text-white">Peta</button>
          <button type="button" id="btnMapSatellite" class="px-2.5 py-1 text-[11px] font-semibold rounded-lg text-slate-600 hover:bg-slate-100">Satelit</button>
        </div>
        <!-- Legenda Mini -->
        <div class="absolute bottom-2.5 left-2.5 z-[400] inline-flex items-center gap-2.5 px-2.5 py-1 rounded-full bg-white/95 shadow-sm border border-slate-200 text-[10px] font-medium text-slate-700 pointer-events-none">
          <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-600"></span>Titik Kegiatan</span>
          <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-600"></span>Posisi Anda</span>
        </div>
        <!-- Tombol Fokus Titik Kegiatan -->
        <button type="button" id="btnFocusTarget" title="Fokus ke Titik Kegiatan" class="absolute bottom-7 right-2.5 z-[400] px-2.5 py-1.5 rounded-xl bg-white/95 hover:bg-emerald-50 text-emerald-700 text-[11px] font-semibold shadow border border-slate-200 transition">
          🎯 Titik Kegiatan
        </button>
      </div>

      <div class="flex justify-center mt-3.5 mb-3">
        <span id="radiusBadge" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
          <span id="radiusText">Mendeteksi lokasi GPS...</span>
        </span>
      </div>

      <div class="grid grid-cols-3 gap-2 mb-3 text-center">
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-2"><p class="text-[11px] text-slate-500">Jarak</p><p id="distanceVal" class="text-sm font-bold text-slate-800">-</p></div>
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-2"><p class="text-[11px] text-slate-500">Radius</p><p id="radiusInfoVal" class="text-sm font-bold text-slate-800">100 m</p></div>
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-2"><p class="text-[11px] text-slate-500">Akurasi</p><p id="accuracyVal" class="text-sm font-bold text-slate-800">-</p></div>
      </div>
      <p id="gpsHint" class="hidden text-center text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-2.5 py-1.5 mb-2.5"></p>
      <p id="coordsVal" class="text-center text-[11px] text-slate-400 font-mono mb-1">Koordinat Anda: -</p>
      <p id="targetCoordsVal" class="text-center text-[11px] text-emerald-700/80 font-mono mb-3">Titik Kegiatan: -</p>
      <button type="button" id="refreshLocationBtn" class="w-full py-2.5 px-4 rounded-xl border border-emerald-600/60 text-emerald-700 hover:bg-emerald-50 text-xs sm:text-sm font-semibold transition">
        Refresh Lokasi GPS
      </button>
    </section>

    <!-- KARTU 4: FORMULIR DATA KEHADIRAN -->
    <form id="attendanceForm" class="hidden bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-5 space-y-5" novalidate>
      <!-- NIP -->
      <div>
        <div class="flex flex-wrap items-center justify-between gap-1 mb-1.5">
          <label for="nipInput" class="text-xs sm:text-sm font-semibold text-gray-700">NIP <span class="text-red-500">*</span> <span class="text-xs font-normal text-gray-400">(18 digit)</span></label>
          <span id="nipStatus" class="text-[11px] sm:text-xs font-medium text-gray-400">Masukkan 18 digit NIP</span>
        </div>
        <div class="flex gap-2">
          <input type="text" id="nipInput" name="nip" maxlength="18" placeholder="Masukkan 18 digit NIP" class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono" required />
          <button type="button" id="lookupNipBtn" class="px-3.5 py-2.5 rounded-lg border border-emerald-600/50 text-emerald-700 hover:bg-emerald-50 text-xs font-semibold flex-shrink-0">Cari</button>
        </div>
      </div>

      <!-- DATA PEGAWAI OTOMATIS -->
      <div class="rounded-xl bg-gray-50 border border-gray-200/90 p-4 space-y-2.5">
        <div class="flex items-center justify-between border-b border-gray-200/70 pb-2">
          <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Data Pegawai (Otomatis)</span>
          <span id="employeeBadge" class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Belum Terverifikasi</span>
        </div>
        <div class="space-y-2 text-sm">
          <div><p class="text-[11px] text-gray-500">Nama Lengkap</p><p id="displayNama" class="font-semibold text-gray-800">-</p></div>
          <div><p class="text-[11px] text-gray-500">Jabatan</p><p id="displayJabatan" class="font-semibold text-gray-800">-</p></div>
          <div><p class="text-[11px] text-gray-500">Satuan Kerja</p><p id="displaySatker" class="font-semibold text-gray-800">-</p></div>
        </div>
      </div>

      <!-- FOTO KEHADIRAN (KAMERA DEPAN/BELAKANG RASIO 4:3 IDENTIK + UPLOAD) -->
      <div id="photoFormSection" class="pt-1">
        <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Foto Kehadiran <span class="text-red-500">*</span></label>
        <input type="file" id="uploadPhotoInput" accept="image/*" class="hidden" />
        <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 sm:p-5 text-center bg-gray-50/50">
          <!-- Awal -->
          <div id="cameraInitialState" class="flex flex-col items-center">
            <p class="text-sm font-semibold text-gray-800">Ambil atau Upload Foto Kehadiran</p>
            <p class="text-xs text-gray-500 mt-1 mb-4 max-w-xs">Foto kamera langsung otomatis diberi tag NIP, Nama, lokasi &amp; waktu. Foto upload disimpan tanpa tag.</p>
            <div class="flex flex-wrap items-center justify-center gap-2.5">
              <button type="button" id="openCameraBtn" class="px-4 py-2.5 rounded-lg bg-[#007A4D] hover:bg-[#005C3A] text-white text-xs sm:text-sm font-semibold shadow-sm">Buka Kamera</button>
              <button type="button" id="uploadPhotoBtn" class="px-4 py-2.5 rounded-lg border border-emerald-600 text-emerald-700 bg-white hover:bg-emerald-50 text-xs sm:text-sm font-semibold">Upload Foto</button>
            </div>
          </div>

          <!-- Live Preview (Rasio 4:3 Identik dengan Hasil Foto) -->
          <div id="cameraLiveState" class="hidden flex-col items-center">
            <div class="relative w-full max-w-sm aspect-[4/3] rounded-lg overflow-hidden bg-black mb-3 shadow">
              <video id="cameraVideo" autoplay playsinline muted class="w-full h-full object-cover transform scale-x-[-1]"></video>
              <div id="cameraLoadingOverlay" class="absolute inset-0 bg-black/75 text-white flex items-center justify-center text-xs">Memuat kamera...</div>
              <div class="absolute top-2 left-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                <span id="cameraFacingLabel">Kamera Depan</span>
              </div>
              <button type="button" id="switchCameraTopBtn" title="Ganti Kamera Depan/Belakang" class="absolute top-2 right-2 px-2.5 py-1 rounded-full bg-black/60 hover:bg-black/80 text-white text-[10px] font-semibold backdrop-blur-xs">
                🔄 Putar
              </button>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2">
              <button type="button" id="capturePhotoBtn" disabled class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs sm:text-sm font-semibold">Ambil Foto</button>
              <button type="button" id="switchCameraBtn" class="px-3.5 py-2 rounded-lg border border-emerald-600/60 bg-white hover:bg-emerald-50 text-emerald-700 text-xs sm:text-sm font-semibold">Kamera Belakang</button>
              <button type="button" id="cancelCameraBtn" class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 text-xs sm:text-sm">Batal</button>
            </div>
          </div>

          <!-- Hasil Foto (Rasio 4:3 Identik) -->
          <div id="cameraCapturedState" class="hidden flex-col items-center">
            <div id="capturedPhotoFrame" class="w-full max-w-sm aspect-[4/3] rounded-lg overflow-hidden border border-emerald-200 shadow-sm mb-3 bg-black">
              <img id="capturedPhotoImg" alt="Preview Foto" class="w-full h-full object-cover" />
            </div>
            <div id="photoMetaContainer" class="flex flex-wrap items-center justify-center gap-1.5 mb-3 text-[11px]">
              <span id="photoMetaTime" class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 border border-gray-200 font-medium"></span>
              <span id="photoMetaLoc" class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium"></span>
            </div>
            <button type="button" id="retakePhotoBtn" class="px-4 py-2 rounded-lg border border-emerald-600/60 text-emerald-700 hover:bg-emerald-50 text-xs sm:text-sm font-semibold">Ganti / Ambil Ulang Foto</button>
          </div>

          <canvas id="photoCaptureCanvas" class="hidden"></canvas>
        </div>
      </div>

      <!-- TANDA TANGAN -->
      <div class="pt-1">
        <div class="flex items-center justify-between mb-2">
          <label class="text-xs sm:text-sm font-semibold text-gray-700">Tanda Tangan <span class="text-red-500">*</span></label>
          <button type="button" id="clearSignatureBtn" class="px-2.5 py-1 rounded-md border border-red-300 text-red-600 hover:bg-red-50 text-xs font-medium">Clear</button>
        </div>
        <div class="relative w-full h-40 sm:h-44 border-2 border-dashed border-gray-300 rounded-xl bg-white overflow-hidden">
          <div id="signaturePlaceholder" class="absolute inset-0 flex items-center justify-center pointer-events-none text-gray-400 text-xs">Tanda tangan di area ini</div>
          <canvas id="signatureCanvas" class="w-full h-full block cursor-crosshair"></canvas>
        </div>
      </div>

      <!-- SUBMIT -->
      <button type="submit" id="submitBtn" class="w-full py-3 px-4 rounded-xl bg-[#007A4D] hover:bg-[#005C3A] disabled:opacity-60 text-white font-semibold text-sm shadow-sm transition">
        Simpan Absensi
      </button>
    </form>
  </main>

  <!-- TOAST -->
  <div id="toastContainer" class="fixed bottom-4 left-1/2 -translate-x-1/2 z-50 w-[92%] max-w-md pointer-events-none hidden">
    <div id="toastBox" class="pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-sm font-medium text-white bg-gray-900 animate-fade-slide-up">
      <span id="toastMessage"></span>
    </div>
  </div>

  <!-- MODAL SUKSES -->
  <div id="successModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden animate-fade-slide-up">
      <div class="bg-emerald-600 text-white px-5 py-4 text-center">
        <h3 class="text-lg font-bold">Absensi Berhasil Disimpan!</h3>
        <p id="modalTimestamp" class="text-xs text-emerald-100 mt-0.5"></p>
      </div>
      <div class="p-5 space-y-3 text-xs sm:text-sm">
        <div class="bg-gray-50 rounded-xl p-3.5 space-y-1.5 border border-gray-100">
          <div class="flex justify-between gap-2"><span class="text-gray-500">NIP</span><span id="summaryNip" class="font-semibold text-gray-800"></span></div>
          <div class="flex justify-between gap-2"><span class="text-gray-500">Nama</span><span id="summaryNama" class="font-semibold text-gray-800 text-right"></span></div>
          <div class="flex justify-between gap-2"><span class="text-gray-500">Jabatan</span><span id="summaryJabatan" class="font-semibold text-gray-800 text-right"></span></div>
          <div class="flex justify-between gap-2"><span class="text-gray-500">Satker</span><span id="summarySatker" class="font-semibold text-gray-800 text-right"></span></div>
        </div>
        <button type="button" id="closeModalBtn" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm">Selesai &amp; Tutup</button>
      </div>
    </div>
  </div>

  <script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
    const BASE_URL = @json(rtrim(url('/'), '/'));
    const SERVER_KEGIATAN = @json($kegiatan);
    const SERVER_LINK_STATE = @json($linkState);

    let toastTimer = null;
    function showToast(message, type = 'info') {
      const container = document.getElementById('toastContainer');
      const box = document.getElementById('toastBox');
      document.getElementById('toastMessage').textContent = message;
      box.className = 'pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-sm font-medium text-white animate-fade-slide-up ' +
        (type === 'success' ? 'bg-emerald-700' : type === 'error' ? 'bg-red-600' : 'bg-gray-900');
      container.classList.remove('hidden');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => container.classList.add('hidden'), 3500);
    }

    function formatDateLongId(dateStr) {
      if (!dateStr) return '-';
      const parts = String(dateStr).slice(0, 10).split('-');
      if (parts.length !== 3) return dateStr;
      const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
      return `${String(parseInt(parts[2], 10)).padStart(2, '0')} ${bulan[parseInt(parts[1], 10) - 1] || parts[1]} ${parts[0]}`;
    }

    // STATE GPS & MAP
    function parseCoord(val, fallback) {
      const num = parseFloat(String(val ?? '').replace(',', '.'));
      return Number.isFinite(num) ? num : fallback;
    }

    let TARGET_LAT = SERVER_KEGIATAN ? parseCoord(SERVER_KEGIATAN.lat, -7.6051) : -7.6051;
    let TARGET_LNG = SERVER_KEGIATAN ? parseCoord(SERVER_KEGIATAN.lng, 111.9035) : 111.9035;
    let MAX_RADIUS_METERS = SERVER_KEGIATAN ? (parseInt(SERVER_KEGIATAN.radius, 10) || 100) : 100;
    let currentLat = null, currentLng = null, currentDistance = null, currentAccuracy = null;
    let hasGpsFix = false, gpsWatchId = null;
    let map = null, userMarker = null, accuracyCircle = null, targetMarker = null, radiusCircle = null, streetLayer = null, satelliteLayer = null;

    function calculateDistanceMeters(lat1, lon1, lat2, lon2) {
      const R = 6371e3, toRad = (d) => (d * Math.PI) / 180;
      const dLat = toRad(lat2 - lat1), dLon = toRad(lon2 - lon1);
      const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
      return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }

    function fitMapView(userLat, userLng, distance) {
      if (!map || !radiusCircle) return;
      map.invalidateSize();
      if (distance <= 2000) {
        // Tampilkan sekaligus Titik Kegiatan + Radius + Posisi Anda
        const bounds = radiusCircle.getBounds().extend([userLat, userLng]);
        map.fitBounds(bounds, { padding: [32, 32], maxZoom: 17, animate: true });
      } else {
        // Jika peserta jauh (> 2km), tetap pusatkan ke Titik Kegiatan agar tidak hilang
        map.setView([TARGET_LAT, TARGET_LNG], 17, { animate: true });
      }
    }

    function updateGpsUI(lat, lng, distance, accuracy) {
      currentLat = lat; currentLng = lng; currentDistance = distance; currentAccuracy = accuracy;
      hasGpsFix = true;

      if (map) {
        if (!userMarker) {
          const userIcon = L.divIcon({
            className: 'custom-leaflet-icon',
            html: `<div class="relative flex items-center justify-center w-6 h-6">
              <span class="animate-ping absolute inline-flex h-6 w-6 rounded-full bg-blue-400 opacity-60"></span>
              <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-blue-600 border-2 border-white shadow-md"></span>
            </div>`,
            iconSize: [24, 24],
            iconAnchor: [12, 12]
          });
          userMarker = L.marker([lat, lng], { icon: userIcon, zIndexOffset: 500 }).addTo(map).bindPopup('Posisi Anda (GPS)');
        } else {
          userMarker.setLatLng([lat, lng]);
        }

        if (!accuracyCircle) {
          accuracyCircle = L.circle([lat, lng], {
            color: '#2563eb', weight: 1, fillColor: '#3b82f6', fillOpacity: 0.12, radius: Math.min(accuracy, 500)
          }).addTo(map);
        } else {
          accuracyCircle.setLatLng([lat, lng]);
          accuracyCircle.setRadius(Math.min(accuracy, 500));
        }
      }
      fitMapView(lat, lng, distance);

      document.getElementById('distanceVal').textContent = `${distance} m`;
      document.getElementById('accuracyVal').textContent = `±${accuracy} m`;
      document.getElementById('coordsVal').textContent = `Koordinat Anda: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
      document.getElementById('targetCoordsVal').textContent = `Titik Kegiatan: ${TARGET_LAT.toFixed(6)}, ${TARGET_LNG.toFixed(6)}`;

      const hintEl = document.getElementById('gpsHint');
      if (accuracy > 100) {
        hintEl.textContent = `⚠️ Akurasi GPS masih rendah (±${accuracy}m). Jika memakai HP, aktifkan Lokasi Akurasi Tinggi / keluar ruangan. Jika memakai Laptop/PC, lokasi diambil dari perkiraan IP/Wi-Fi.`;
        hintEl.classList.remove('hidden');
      } else {
        hintEl.classList.add('hidden');
      }

      const badge = document.getElementById('radiusBadge');
      const text = document.getElementById('radiusText');
      if (distance <= MAX_RADIUS_METERS) {
        badge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
        text.textContent = '✓ Dalam Radius Absensi';
      } else {
        badge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200';
        text.textContent = `✕ Di Luar Radius (${distance}m / maks ${MAX_RADIUS_METERS}m)`;
      }
    }

    function stopGpsWatch() {
      if (gpsWatchId !== null && 'geolocation' in navigator) {
        navigator.geolocation.clearWatch(gpsWatchId);
        gpsWatchId = null;
      }
    }

    function requestGpsLocation(silent = false) {
      const badge = document.getElementById('radiusBadge');
      const text = document.getElementById('radiusText');
      const hintEl = document.getElementById('gpsHint');

      if (!('geolocation' in navigator)) {
        badge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200';
        text.textContent = '✕ Browser tidak mendukung GPS';
        return;
      }

      stopGpsWatch();
      badge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200';
      text.textContent = '📡 Mengunci sinyal GPS akurasi tinggi...';

      let notified = false;
      gpsWatchId = navigator.geolocation.watchPosition(
        (pos) => {
          const { latitude, longitude, accuracy } = pos.coords;
          const acc = Math.round(accuracy);
          const dist = calculateDistanceMeters(TARGET_LAT, TARGET_LNG, latitude, longitude);

          // Jika sudah pernah dapat fix yang jauh lebih akurat, abaikan lompatan kasar
          if (hasGpsFix && currentAccuracy !== null && acc > currentAccuracy * 2 && acc > 100) {
            return;
          }

          updateGpsUI(latitude, longitude, dist, acc);
          if (!silent && !notified) {
            notified = true;
            showToast(`Lokasi GPS diperbarui (akurasi ±${acc}m)`, 'success');
          }
        },
        (err) => {
          badge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200';
          const reason = err.code === 1
            ? 'Izin lokasi ditolak. Aktifkan izin lokasi browser.'
            : err.code === 3
              ? 'Waktu pencarian GPS habis. Coba klik Refresh Lokasi.'
              : 'Sinyal GPS tidak tersedia. Pastikan GPS/Lokasi HP aktif.';
          text.textContent = `✕ ${reason}`;
          hintEl.textContent = `⚠️ ${reason}`;
          hintEl.classList.remove('hidden');
          if (!silent) showToast(reason, 'error');
        },
        { enableHighAccuracy: true, maximumAge: 0, timeout: 15000 }
      );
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
        color: '#059669', weight: 2, dashArray: '6, 6', fillColor: '#10b981', fillOpacity: 0.14, radius: MAX_RADIUS_METERS
      }).addTo(map);

      // Pin Hijau khusus Titik Lokasi Kegiatan
      const targetIcon = L.divIcon({
        className: 'custom-leaflet-icon',
        html: `<div class="relative flex flex-col items-center">
          <div class="w-7 h-7 rounded-full bg-emerald-600 border-2 border-white shadow-md flex items-center justify-center text-white text-xs font-bold">📍</div>
          <div class="w-2 h-2 bg-emerald-600 rotate-45 -mt-1 border-r border-b border-white"></div>
        </div>`,
        iconSize: [28, 32],
        iconAnchor: [14, 32],
        popupAnchor: [0, -32]
      });

      targetMarker = L.marker([TARGET_LAT, TARGET_LNG], { icon: targetIcon, zIndexOffset: 600 })
        .addTo(map)
        .bindPopup(`<div class="text-xs font-semibold text-slate-800">${SERVER_KEGIATAN ? SERVER_KEGIATAN.lokasi : 'Lokasi Kegiatan'}</div><div class="text-[10px] font-mono text-emerald-700">${TARGET_LAT.toFixed(6)}, ${TARGET_LNG.toFixed(6)}</div>`);

      document.getElementById('btnFocusTarget').addEventListener('click', () => {
        map.invalidateSize();
        map.setView([TARGET_LAT, TARGET_LNG], 17, { animate: true });
        targetMarker.openPopup();
      });

      document.getElementById('btnMapStreet').addEventListener('click', () => {
        if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);
        if (!map.hasLayer(streetLayer)) streetLayer.addTo(map);
        document.getElementById('btnMapStreet').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-emerald-600 text-white';
        document.getElementById('btnMapSatellite').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-lg text-slate-600 hover:bg-slate-100';
      });
      document.getElementById('btnMapSatellite').addEventListener('click', () => {
        if (map.hasLayer(streetLayer)) map.removeLayer(streetLayer);
        if (!map.hasLayer(satelliteLayer)) satelliteLayer.addTo(map);
        document.getElementById('btnMapSatellite').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-emerald-600 text-white';
        document.getElementById('btnMapStreet').className = 'px-2.5 py-1 text-[11px] font-semibold rounded-lg text-slate-600 hover:bg-slate-100';
      });

      document.getElementById('targetCoordsVal').textContent = `Titik Kegiatan: ${TARGET_LAT.toFixed(6)}, ${TARGET_LNG.toFixed(6)}`;

      setTimeout(() => {
        map.invalidateSize();
        map.setView([TARGET_LAT, TARGET_LNG], 17);
        requestGpsLocation(true);
      }, 220);
    }

    document.getElementById('refreshLocationBtn').addEventListener('click', () => requestGpsLocation(false));

    // LOOKUP NIP KE API LARAVEL
    const nipInput = document.getElementById('nipInput');
    const nipStatus = document.getElementById('nipStatus');
    let currentEmployee = null;
    let lookupController = null;

    async function lookupNip(showFeedback = false) {
      const nip = nipInput.value.replace(/\D/g, '').trim();
      if (nip.length < 18) {
        currentEmployee = null;
        document.getElementById('displayNama').textContent = '-';
        document.getElementById('displayJabatan').textContent = '-';
        document.getElementById('displaySatker').textContent = '-';
        document.getElementById('employeeBadge').textContent = 'Belum Terverifikasi';
        document.getElementById('employeeBadge').className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700';
        nipStatus.textContent = nip.length ? `${nip.length}/18 digit` : 'Masukkan 18 digit NIP';
        nipStatus.className = 'text-[11px] sm:text-xs font-medium text-amber-600';
        return;
      }

      if (lookupController) lookupController.abort();
      lookupController = new AbortController();
      nipStatus.textContent = 'Mencari data pegawai...';
      nipStatus.className = 'text-[11px] sm:text-xs font-medium text-blue-600';

      try {
        const res = await fetch(`${BASE_URL}/api/pegawai/lookup/${nip}`, {
          headers: { 'Accept': 'application/json' },
          signal: lookupController.signal
        });
        const json = await res.json();
        if (!res.ok || !json.found) throw new Error(json.message || 'NIP tidak terdaftar');

        currentEmployee = json.data;
        document.getElementById('displayNama').textContent = currentEmployee.nama;
        document.getElementById('displayJabatan').textContent = currentEmployee.jabatan;
        document.getElementById('displaySatker').textContent = currentEmployee.satker;
        document.getElementById('employeeBadge').textContent = 'Terverifikasi';
        document.getElementById('employeeBadge').className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700';
        nipStatus.textContent = 'Data ditemukan & terisi otomatis';
        nipStatus.className = 'text-[11px] sm:text-xs font-medium text-emerald-600';

        // Perbarui watermark foto jika pegawai sudah terlanjur ambil selfie sebelum mengetik NIP
        if (lastRawSelfieCanvas && capturedPhotoMethod === 'Selfie GPS') {
          renderWatermarkedPhotoFromCanvas(lastRawSelfieCanvas, lastSelfieTimeText);
        }

        if (showFeedback) showToast(`Pegawai ${currentEmployee.nama} ditemukan`, 'success');
      } catch (err) {
        if (err.name === 'AbortError') return;
        currentEmployee = null;
        document.getElementById('displayNama').textContent = '-';
        document.getElementById('displayJabatan').textContent = '-';
        document.getElementById('displaySatker').textContent = '-';
        document.getElementById('employeeBadge').textContent = 'Tidak Ditemukan';
        document.getElementById('employeeBadge').className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700';
        nipStatus.textContent = 'NIP tidak terdaftar di database';
        nipStatus.className = 'text-[11px] sm:text-xs font-medium text-red-600';
        if (showFeedback) showToast(err.message, 'error');
      }
    }

    nipInput.addEventListener('input', () => {
      nipInput.value = nipInput.value.replace(/\D/g, '');
      lookupNip(false);
    });
    document.getElementById('lookupNipBtn').addEventListener('click', () => lookupNip(true));

    // =========================================================
    // KAMERA DEPAN/BELAKANG (RASIO 4:3 IDENTIK) & WATERMARK NIP - NAMA
    // =========================================================
    const cameraInitialState = document.getElementById('cameraInitialState');
    const cameraLiveState = document.getElementById('cameraLiveState');
    const cameraCapturedState = document.getElementById('cameraCapturedState');
    const cameraVideo = document.getElementById('cameraVideo');
    const capturePhotoBtn = document.getElementById('capturePhotoBtn');
    const capturedPhotoImg = document.getElementById('capturedPhotoImg');
    const capturedPhotoFrame = document.getElementById('capturedPhotoFrame');
    const photoCaptureCanvas = document.getElementById('photoCaptureCanvas');
    const uploadPhotoInput = document.getElementById('uploadPhotoInput');
    const photoMetaContainer = document.getElementById('photoMetaContainer');
    const cameraFacingLabel = document.getElementById('cameraFacingLabel');
    const switchCameraBtn = document.getElementById('switchCameraBtn');

    let cameraStream = null;
    let currentFacingMode = 'user'; // 'user' = depan, 'environment' = belakang
    let capturedPhotoDataUrl = null;
    let capturedPhotoMethod = 'Selfie GPS';
    let lastRawSelfieCanvas = null;
    let lastSelfieTimeText = '';

    function setCameraView(active) {
      [cameraInitialState, cameraLiveState, cameraCapturedState].forEach((el) => {
        el.classList.toggle('hidden', el !== active);
        el.classList.toggle('flex', el === active);
      });
    }

    function stopCameraStream() {
      if (cameraStream) {
        cameraStream.getTracks().forEach((t) => t.stop());
        cameraStream = null;
      }
      cameraVideo.srcObject = null;
    }

    function updateCameraMirrorUI() {
      const isFront = currentFacingMode === 'user';
      cameraVideo.classList.toggle('scale-x-[-1]', isFront);
      cameraFacingLabel.textContent = isFront ? 'Kamera Depan' : 'Kamera Belakang';
      switchCameraBtn.textContent = isFront ? 'Kamera Belakang' : 'Kamera Depan';
    }

    function getFormattedWibTimestamp() {
      const now = new Date(), pad = (n) => String(n).padStart(2, '0');
      return `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()} • ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`;
    }

    function renderWatermarkedPhotoFromCanvas(rawCanvas, timeText) {
      const w = rawCanvas.width;
      const h = rawCanvas.height;
      photoCaptureCanvas.width = w;
      photoCaptureCanvas.height = h;
      const ctx = photoCaptureCanvas.getContext('2d');

      ctx.drawImage(rawCanvas, 0, 0, w, h);

      const lokasiName = SERVER_KEGIATAN ? SERVER_KEGIATAN.lokasi : 'Kemenag Nganjuk';
      const empText = currentEmployee
        ? `${currentEmployee.nip} - ${currentEmployee.nama}`
        : (nipInput.value.trim() ? `${nipInput.value.trim()} - Pegawai` : 'NIP - Nama Pegawai');

      const fontSize = Math.max(18, Math.round(w * 0.024));
      const padX = Math.round(w * 0.03);
      const padY = Math.round(fontSize * 0.8);
      const lineGap = Math.round(fontSize * 1.45);
      const barH = padY * 2 + lineGap * 2.7;

      const grad = ctx.createLinearGradient(0, h - barH - 24, 0, h);
      grad.addColorStop(0, 'rgba(0,0,0,0)');
      grad.addColorStop(0.25, 'rgba(0,0,0,0.72)');
      grad.addColorStop(1, 'rgba(0,0,0,0.9)');
      ctx.fillStyle = grad;
      ctx.fillRect(0, h - barH - 24, w, barH + 24);

      ctx.fillStyle = '#10b981';
      ctx.fillRect(padX, h - barH + padY * 0.6, 5, barH - padY * 1.2);

      const x = padX + 16;
      let y = h - barH + padY + fontSize * 0.8;

      // Baris 1: NIP - Nama
      ctx.fillStyle = '#ffffff';
      ctx.font = `700 ${Math.round(fontSize * 1.05)}px Inter, sans-serif`;
      ctx.fillText(empText, x, y);

      // Baris 2: Waktu
      y += lineGap;
      ctx.fillStyle = '#d1fae5';
      ctx.font = `600 ${fontSize}px Inter, sans-serif`;
      ctx.fillText(`🕒 ${timeText}`, x, y);

      // Baris 3: Lokasi & Koordinat
      y += lineGap;
      ctx.fillStyle = '#f3f4f6';
      ctx.font = `500 ${Math.round(fontSize * 0.92)}px Inter, sans-serif`;
      const coordText = hasGpsFix ? `${currentLat.toFixed(5)}, ${currentLng.toFixed(5)} (${currentDistance}m)` : 'Menunggu GPS';
      ctx.fillText(`📍 ${lokasiName} • ${coordText}`, x, y);

      capturedPhotoDataUrl = photoCaptureCanvas.toDataURL('image/jpeg', 0.9);
      capturedPhotoMethod = 'Selfie GPS';
      capturedPhotoFrame.className = 'w-full max-w-sm aspect-[4/3] rounded-lg overflow-hidden border border-emerald-200 shadow-sm mb-3 bg-black';
      capturedPhotoImg.className = 'w-full h-full object-cover';
      capturedPhotoImg.src = capturedPhotoDataUrl;

      document.getElementById('photoMetaTime').textContent = `🕒 ${timeText}`;
      document.getElementById('photoMetaLoc').textContent = hasGpsFix ? `📍 ${lokasiName} (${currentDistance}m)` : `📍 ${lokasiName}`;
      photoMetaContainer.classList.remove('hidden');
      photoMetaContainer.classList.add('flex');
    }

    async function startCamera(facingMode = currentFacingMode) {
      currentFacingMode = facingMode;
      stopCameraStream();
      updateCameraMirrorUI();
      capturePhotoBtn.disabled = true;
      document.getElementById('cameraLoadingOverlay').classList.remove('hidden');
      setCameraView(cameraLiveState);

      try {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
          throw new Error('Kamera tidak didukung di browser ini.');
        }
        try {
          cameraStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: currentFacingMode }, width: { ideal: 1280 }, height: { ideal: 960 } },
            audio: false
          });
        } catch (err) {
          cameraStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
        }

        cameraVideo.srcObject = cameraStream;
        await cameraVideo.play();
        const waitFrame = () => {
          if (cameraVideo.readyState >= 2 && cameraVideo.videoWidth > 0) {
            document.getElementById('cameraLoadingOverlay').classList.add('hidden');
            capturePhotoBtn.disabled = false;
          } else if (cameraStream) {
            requestAnimationFrame(waitFrame);
          }
        };
        requestAnimationFrame(waitFrame);
      } catch (err) {
        stopCameraStream();
        setCameraView(cameraInitialState);
        showToast('Kamera tidak dapat diakses. Gunakan Upload Foto.', 'error');
      }
    }

    function toggleCameraFacing() {
      const next = currentFacingMode === 'user' ? 'environment' : 'user';
      startCamera(next);
    }

    document.getElementById('openCameraBtn').addEventListener('click', () => startCamera(currentFacingMode));
    document.getElementById('switchCameraBtn').addEventListener('click', toggleCameraFacing);
    document.getElementById('switchCameraTopBtn').addEventListener('click', toggleCameraFacing);
    document.getElementById('cancelCameraBtn').addEventListener('click', () => { stopCameraStream(); setCameraView(cameraInitialState); });
    document.getElementById('uploadPhotoBtn').addEventListener('click', () => uploadPhotoInput.click());

    capturePhotoBtn.addEventListener('click', () => {
      if (cameraVideo.readyState < 2 || !cameraVideo.videoWidth) return;

      // Center-crop sesuai rasio 4:3 (1200x900) agar identik dengan tampilan preview object-cover
      const outW = 1200, outH = 900;
      const targetAspect = outW / outH;
      const vw = cameraVideo.videoWidth;
      const vh = cameraVideo.videoHeight;
      const videoAspect = vw / vh;

      let sx = 0, sy = 0, sw = vw, sh = vh;
      if (videoAspect > targetAspect) {
        sw = Math.round(vh * targetAspect);
        sx = Math.round((vw - sw) / 2);
      } else {
        sh = Math.round(vw / targetAspect);
        sy = Math.round((vh - sh) / 2);
      }

      const rawCanvas = document.createElement('canvas');
      rawCanvas.width = outW;
      rawCanvas.height = outH;
      const rCtx = rawCanvas.getContext('2d');
      rCtx.save();
      if (currentFacingMode === 'user') {
        rCtx.translate(outW, 0);
        rCtx.scale(-1, 1);
      }
      rCtx.drawImage(cameraVideo, sx, sy, sw, sh, 0, 0, outW, outH);
      rCtx.restore();

      lastRawSelfieCanvas = rawCanvas;
      lastSelfieTimeText = getFormattedWibTimestamp();
      renderWatermarkedPhotoFromCanvas(lastRawSelfieCanvas, lastSelfieTimeText);

      stopCameraStream();
      setCameraView(cameraCapturedState);
      showToast('Foto berhasil diambil', 'success');
    });

    uploadPhotoInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        stopCameraStream();
        lastRawSelfieCanvas = null;
        capturedPhotoDataUrl = ev.target.result;
        capturedPhotoMethod = 'Upload Foto';
        capturedPhotoFrame.className = 'w-full max-w-sm rounded-lg overflow-hidden border border-emerald-200 shadow-sm mb-3 bg-black';
        capturedPhotoImg.className = 'w-full max-h-72 object-contain mx-auto';
        capturedPhotoImg.src = capturedPhotoDataUrl;
        photoMetaContainer.classList.add('hidden');
        photoMetaContainer.classList.remove('flex');
        setCameraView(cameraCapturedState);
        showToast('Foto berhasil diupload tanpa tag', 'success');
      };
      reader.readAsDataURL(file);
      uploadPhotoInput.value = '';
    });

    document.getElementById('retakePhotoBtn').addEventListener('click', () => {
      capturedPhotoDataUrl = null;
      lastRawSelfieCanvas = null;
      setCameraView(cameraInitialState);
    });

    // TANDA TANGAN DIGITAL
    const sigCanvas = document.getElementById('signatureCanvas');
    const sigPlaceholder = document.getElementById('signaturePlaceholder');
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
      sigCtx.lineCap = 'round'; sigCtx.lineJoin = 'round';
      sigCtx.lineWidth = 2.5; sigCtx.strokeStyle = '#111827';
      if (prev) {
        const img = new Image();
        img.onload = () => sigCtx.drawImage(img, 0, 0, rect.width, rect.height);
        img.src = prev;
      }
    }

    function getPos(e) {
      const r = sigCanvas.getBoundingClientRect();
      return { x: (e.touches ? e.touches[0].clientX : e.clientX) - r.left, y: (e.touches ? e.touches[0].clientY : e.clientY) - r.top };
    }
    function startDraw(e) {
      e.preventDefault(); isDrawing = true;
      if (!hasSignature) { hasSignature = true; sigPlaceholder.classList.add('hidden'); }
      const p = getPos(e); sigCtx.beginPath(); sigCtx.moveTo(p.x, p.y);
    }
    function moveDraw(e) {
      if (!isDrawing) return; e.preventDefault();
      const p = getPos(e); sigCtx.lineTo(p.x, p.y); sigCtx.stroke();
    }
    function endDraw() { if (isDrawing) { isDrawing = false; sigCtx.closePath(); } }

    sigCanvas.addEventListener('mousedown', startDraw);
    sigCanvas.addEventListener('mousemove', moveDraw);
    window.addEventListener('mouseup', endDraw);
    sigCanvas.addEventListener('touchstart', startDraw, { passive: false });
    sigCanvas.addEventListener('touchmove', moveDraw, { passive: false });
    sigCanvas.addEventListener('touchend', endDraw);
    document.getElementById('clearSignatureBtn').addEventListener('click', () => {
      const r = sigCanvas.getBoundingClientRect();
      sigCtx.clearRect(0, 0, r.width, r.height);
      hasSignature = false;
      sigPlaceholder.classList.remove('hidden');
    });

    // SUBMIT FORM KE API LARAVEL
    document.getElementById('attendanceForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!SERVER_KEGIATAN || SERVER_LINK_STATE !== 'ACTIVE') return showToast('Formulir absensi tidak aktif.', 'error');
      if (!currentEmployee) { nipInput.focus(); return showToast('Masukkan NIP yang terdaftar terlebih dahulu.', 'error'); }
      if (SERVER_KEGIATAN.validasi_gps && !hasGpsFix) return showToast('Lokasi GPS belum terkunci. Aktifkan izin lokasi lalu klik Refresh Lokasi GPS.', 'error');
      if (SERVER_KEGIATAN.aktif_foto && !capturedPhotoDataUrl) return showToast('Foto kehadiran wajib diambil atau diupload.', 'error');
      if (!hasSignature) return showToast('Tanda tangan wajib diisi.', 'error');

      const submitBtn = document.getElementById('submitBtn');
      submitBtn.disabled = true;
      submitBtn.textContent = 'Menyimpan Absensi...';

      try {
        const res = await fetch(`${BASE_URL}/api/absen/${encodeURIComponent(SERVER_KEGIATAN.kode_kegiatan)}`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
          body: JSON.stringify({
            nip: currentEmployee.nip,
            lat: currentLat,
            lng: currentLng,
            metode_foto: SERVER_KEGIATAN.aktif_foto ? capturedPhotoMethod : 'Tanpa Foto',
            foto_base64: SERVER_KEGIATAN.aktif_foto ? capturedPhotoDataUrl : null,
            ttd_base64: sigCanvas.toDataURL('image/png')
          })
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(json.message || 'Gagal menyimpan absensi.');

        document.getElementById('modalTimestamp').textContent = getFormattedWibTimestamp();
        document.getElementById('summaryNip').textContent = currentEmployee.nip;
        document.getElementById('summaryNama').textContent = currentEmployee.nama;
        document.getElementById('summaryJabatan').textContent = currentEmployee.jabatan;
        document.getElementById('summarySatker').textContent = currentEmployee.satker;
        document.getElementById('successModal').classList.remove('hidden');
        document.getElementById('successModal').classList.add('flex');
      } catch (err) {
        showToast(err.message, 'error');
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan Absensi';
      }
    });

    document.getElementById('closeModalBtn').addEventListener('click', () => {
      document.getElementById('successModal').classList.add('hidden');
      document.getElementById('successModal').classList.remove('flex');
    });

    // INISIALISASI HALAMAN BERDASARKAN STATUS LINK SERVER
    function initPageState() {
      const heroBadge = document.getElementById('heroStatusBadge');
      const heroTitle = document.getElementById('heroTitle');
      const heroSubtitle = document.getElementById('heroSubtitle');
      const detailCard = document.getElementById('detailKegiatanCard');
      const gateCard = document.getElementById('statusGateCard');

      if (!SERVER_KEGIATAN || SERVER_LINK_STATE === 'NOT_FOUND') {
        heroBadge.textContent = 'Link Tidak Valid';
        heroTitle.textContent = 'Kegiatan Tidak Ditemukan';
        heroSubtitle.textContent = 'Periksa kembali tautan atau QR Code dari panitia.';
        document.getElementById('statusGateIconWrap').textContent = '⚠️';
        document.getElementById('statusGateIconWrap').className = 'w-14 h-14 mx-auto mb-3 rounded-2xl bg-red-50 flex items-center justify-center text-2xl';
        document.getElementById('statusGatePill').textContent = 'Tidak Ditemukan';
        document.getElementById('statusGatePill').className = 'inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200 mb-3';
        document.getElementById('statusGateTitle').textContent = 'Tautan Absensi Tidak Valid';
        document.getElementById('statusGateDesc').textContent = 'Kegiatan tidak terdaftar atau sudah dihapus.';
        gateCard.classList.remove('hidden');
        return;
      }

      heroTitle.textContent = SERVER_KEGIATAN.nama;
      heroSubtitle.textContent = SERVER_KEGIATAN.keterangan || 'Silakan isi data kehadiran dengan benar';
      document.getElementById('detailTanggal').textContent = formatDateLongId(SERVER_KEGIATAN.tanggal);
      document.getElementById('detailWaktu').textContent = `${String(SERVER_KEGIATAN.jam_mulai).slice(0, 5)} - ${String(SERVER_KEGIATAN.jam_selesai).slice(0, 5)} WIB`;
      document.getElementById('detailLokasi').textContent = SERVER_KEGIATAN.lokasi;
      detailCard.classList.remove('hidden');

      if (SERVER_LINK_STATE === 'UPCOMING') {
        heroBadge.textContent = 'Belum Dimulai';
        document.getElementById('statusGateIconWrap').textContent = '🕒';
        document.getElementById('statusGateIconWrap').className = 'w-14 h-14 mx-auto mb-3 rounded-2xl bg-blue-50 flex items-center justify-center text-2xl';
        document.getElementById('statusGatePill').textContent = 'Absensi Belum Dibuka';
        document.getElementById('statusGatePill').className = 'inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 mb-3';
        document.getElementById('statusGateTitle').textContent = 'Kegiatan Belum Dimulai';
        document.getElementById('statusGateDesc').textContent = 'Formulir absensi akan dibuka sesuai jadwal kegiatan.';
        gateCard.classList.remove('hidden');

        const tgl = String(SERVER_KEGIATAN.tanggal).slice(0, 10);
        const jam = String(SERVER_KEGIATAN.jam_mulai).slice(0, 5);
        const target = new Date(`${tgl}T${jam}:00`);
        if (target > new Date()) {
          document.getElementById('countdownWrap').classList.remove('hidden');
          const tick = () => {
            const diff = target.getTime() - Date.now();
            if (diff <= 0) { window.location.reload(); return; }
            const s = Math.floor(diff / 1000), pad = (n) => String(n).padStart(2, '0');
            document.getElementById('cdDays').textContent = pad(Math.floor(s / 86400));
            document.getElementById('cdHours').textContent = pad(Math.floor((s % 86400) / 3600));
            document.getElementById('cdMinutes').textContent = pad(Math.floor((s % 3600) / 60));
            document.getElementById('cdSeconds').textContent = pad(s % 60);
          };
          tick();
          setInterval(tick, 1000);
        }
        return;
      }

      if (SERVER_LINK_STATE === 'ENDED') {
        heroBadge.textContent = 'Absensi Ditutup';
        document.getElementById('statusGateIconWrap').textContent = '🔒';
        document.getElementById('statusGateIconWrap').className = 'w-14 h-14 mx-auto mb-3 rounded-2xl bg-slate-100 flex items-center justify-center text-2xl';
        document.getElementById('statusGatePill').textContent = 'Kegiatan Sudah Selesai';
        document.getElementById('statusGatePill').className = 'inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 mb-3';
        document.getElementById('statusGateTitle').textContent = 'Waktu Absensi Telah Berakhir';
        document.getElementById('statusGateDesc').textContent = 'Pengisian daftar hadir untuk kegiatan ini sudah ditutup.';
        gateCard.classList.remove('hidden');
        return;
      }

      // ACTIVE
      heroBadge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span> Absensi Dibuka`;
      document.getElementById('radiusHeaderLabel').textContent = `Radius ${MAX_RADIUS_METERS}m`;
      document.getElementById('radiusInfoVal').textContent = `${MAX_RADIUS_METERS} m`;

      if (SERVER_KEGIATAN.validasi_gps) {
        document.getElementById('gpsCard').classList.remove('hidden');
        initMap();
      }
      if (!SERVER_KEGIATAN.aktif_foto) {
        document.getElementById('photoFormSection').classList.add('hidden');
      }
      document.getElementById('attendanceForm').classList.remove('hidden');
      setTimeout(resizeSignatureCanvas, 120);
    }

    window.addEventListener('load', initPageState);
    window.addEventListener('resize', () => { resizeSignatureCanvas(); if (map) map.invalidateSize(); });
  </script>
</body>
</html>