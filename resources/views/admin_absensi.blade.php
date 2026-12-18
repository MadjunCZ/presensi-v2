<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Admin Panel Absensi - Kantor Kementerian Agama Kab. Nganjuk</title>
  <link rel="icon" type="image/webp" href="{{ asset('images/logo-kemenag.webp') }}" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
        }
      }
    };
  </script>

  <!-- Leaflet CSS & JS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

  <!-- Lucide Icons, SheetJS (XLSX), QRious -->
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

  <style>
    body { font-family: 'Inter', system-ui, sans-serif; background-color: #f8fafc; -webkit-tap-highlight-color: transparent; }
    .leaflet-container { z-index: 10; font-family: 'Inter', system-ui, sans-serif; }
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up { animation: fadeSlideUp 0.22s ease-out forwards; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    @media print {
      body { background: #ffffff !important; }
      .no-print { display: none !important; }
      #printArea { display: block !important; position: static !important; width: 100% !important; padding: 0 !important; margin: 0 !important; }
    }
  </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">

  <div id="appShell" class="no-print flex min-h-screen">
    {{-- Sidebar Navigasi --}}
    @include('admin.partials.sidebar')

    {{-- Konten Kanan --}}
    <div class="flex-1 flex flex-col min-w-0">
      @include('admin.partials.header')

      <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
        @include('admin.partials.tab_dashboard')
        @include('admin.partials.tab_kegiatan')
        @include('admin.partials.tab_laporan')
        @include('admin.partials.tab_pegawai')
      </main>
    </div>
  </div>

  {{-- Modals, Toast, dan Area Cetak --}}
  @include('admin.partials.modals')

  {{-- Seluruh Script JavaScript Panel Admin --}}
  @include('admin.partials.scripts')

</body>
</html>