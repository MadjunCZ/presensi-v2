<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Login Admin - Sistem Absensi Kemenag Kab. Nganjuk</title>
  <link rel="icon" type="image/webp" href="{{ asset('images/logo-kemenag.webp') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200/90 overflow-hidden">
    <!-- Header Hijau Kemenag -->
    <div class="bg-gradient-to-br from-[#007A4D] to-[#005C3A] px-6 py-7 text-center text-white border-b-4 border-yellow-400">
      <div class="w-14 h-14 mx-auto mb-3 flex items-center justify-center">
        <img src="{{ asset('images/logo-kemenag.webp') }}" alt="Logo Kemenag" class="w-14 h-14 object-contain drop-shadow" />
      </div>
      <h1 class="text-lg font-bold tracking-tight">Login Admin Absensi</h1>
      <p class="text-xs text-emerald-100/90 mt-1">Kantor Kementerian Agama Kab. Nganjuk</p>
    </div>

    <!-- Form Login -->
    <form method="POST" action="{{ route('admin.login.post') }}" class="p-6 space-y-4">
      @csrf

      @if ($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs text-red-700 font-medium">
          {{ $errors->first() }}
        </div>
      @endif

      <div>
        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Admin</label>
        <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email') }}"
          required
          autofocus
          placeholder="admin@kemenagnganjuk.go.id"
          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-600 transition"
        />
      </div>

      <div>
        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
        <input
          type="password"
          id="password"
          name="password"
          required
          placeholder="••••••••"
          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-600 transition"
        />
      </div>

      <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
        <span>Ingat sesi saya</span>
      </label>

      <button type="submit" class="w-full py-2.5 rounded-xl bg-[#007A4D] hover:bg-[#005C3A] active:scale-[0.99] text-white font-semibold text-sm shadow-sm transition">
        Masuk ke Panel Admin
      </button>
    </form>
  </div>
</body>
</html>