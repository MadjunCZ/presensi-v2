<?php

declare(strict_types=1);

/**
 * ============================================================================
 * SCRIPT INSTALLER BACKEND LARAVEL + MYSQL & LOGIN ADMIN
 * SISTEM ABSENSI — KANTOR KEMENTERIAN AGAMA KAB. NGANJUK
 * ============================================================================
 * Perubahan yang diterapkan secara otomatis:
 *   1. Membuat 3 file Migration MySQL:
 *      - database/migrations/2026_01_01_000001_create_pegawais_table.php
 *      - database/migrations/2026_01_01_000002_create_kegiatans_table.php
 *      - database/migrations/2026_01_01_000003_create_absensis_table.php
 *   2. Membuat 3 Eloquent Model:
 *      - app/Models/Pegawai.php
 *      - app/Models/Kegiatan.php (termasuk evaluasi status link otomatis)
 *      - app/Models/Absensi.php
 *   3. Membuat Seeder Akun Admin + Data Contoh:
 *      - database/seeders/AdminAbsensiSeeder.php
 *   4. Membuat 5 Controller:
 *      - app/Http/Controllers/AdminAuthController.php (Login & Logout Admin)
 *      - app/Http/Controllers/AbsensiPublicController.php (Form, Lookup NIP, Submit + GPS)
 *      - app/Http/Controllers/AdminKegiatanController.php (CRUD + Toggle Foto/GPS/Status)
 *      - app/Http/Controllers/AdminPegawaiController.php (CRUD + Bulk Delete + Impor XLSX)
 *      - app/Http/Controllers/AdminLaporanController.php (Laporan Kehadiran per Kegiatan)
 *   5. Membuat Halaman Login Admin:
 *      - resources/views/auth/login.blade.php
 *   6. Memperbarui routes/web.php (dengan backup otomatis)
 *   7. (Opsional) Jika form_absensi.html / admin_absensi.html ada di root project,
 *      otomatis disalin ke resources/views/*.blade.php dengan meta CSRF token.
 *
 * Cara menjalankan:
 *   1. Simpan file ini di root proyek Laravel Anda (sejajar dengan file artisan):
 *      C:\laragon\www\absensi-kemenag\install_absensi_backend.php
 *   2. Jalankan perintah:
 *      php install_absensi_backend.php
 *   3. Jalankan migrasi, seeder, dan storage link:
 *      php artisan migrate
 *      php artisan db:seed --class=AdminAbsensiSeeder
 *      php artisan storage:link
 * ============================================================================
 */

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Error: Script ini hanya boleh dijalankan melalui terminal (CLI).\n");
    exit(1);
}

$basePath = getcwd();
if ($basePath === false || !file_exists($basePath . DIRECTORY_SEPARATOR . 'artisan')) {
    fwrite(STDERR, "[ERR] File 'artisan' tidak ditemukan di direktori saat ini.\n");
    fwrite(STDERR, "      Pastikan Anda menjalankan script ini dari root folder project Laravel.\n");
    exit(1);
}

echo "\n====================================================================\n";
echo " INSTALLER BACKEND LARAVEL — ABSENSI KEMENAG KAB. NGANJUK\n";
echo "====================================================================\n\n";

/**
 * Helper untuk menulis file dan membuat direktori jika belum ada.
 */
function writeProjectFile(string $basePath, string $relativePath, string $content): void
{
    $fullPath = $basePath . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath);
    $dir = dirname($fullPath);

    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException("Gagal membuat direktori: {$dir}");
    }

    $bytes = file_put_contents($fullPath, $content);
    if ($bytes === false) {
        throw new RuntimeException("Gagal menulis file: {$relativePath}");
    }

    echo " [OK]  {$relativePath}\n";
}

try {
    // =========================================================================
    // 1. MIGRATION: pegawais, kegiatans, absensis
    // =========================================================================
    echo "1. Membuat Database Migrations...\n";

    writeProjectFile($basePath, 'database/migrations/2026_01_01_000001_create_pegawais_table.php', <<<'EOD'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 18)->unique();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('satuan_kerja');
            $table->timestamps();

            $table->index('satuan_kerja');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
EOD
    );

    writeProjectFile($basePath, 'database/migrations/2026_01_01_000002_create_kegiatans_table.php', <<<'EOD'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kegiatan', 30)->unique();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('lokasi');
            $table->decimal('lat', 10, 7)->default(-7.6051000);
            $table->decimal('lng', 10, 7)->default(111.9035000);
            $table->unsignedInteger('radius')->default(100);
            $table->enum('status', ['Aktif', 'Terjadwal', 'Selesai'])->default('Aktif');
            $table->boolean('aktif_foto')->default(true);
            $table->boolean('validasi_gps')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
EOD
    );

    writeProjectFile($basePath, 'database/migrations/2026_01_01_000003_create_absensis_table.php', <<<'EOD'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->dateTime('waktu_absen');
            $table->unsignedInteger('jarak_meter')->default(0);
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->boolean('dalam_radius')->default(true);
            $table->enum('metode_foto', ['Selfie GPS', 'Upload Foto', 'Tanpa Foto'])->default('Selfie GPS');
            $table->string('foto_path')->nullable();
            $table->string('ttd_path');
            $table->timestamps();

            // Mencegah pegawai absen ganda pada kegiatan yang sama
            $table->unique(['kegiatan_id', 'pegawai_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
EOD
    );

    // =========================================================================
    // 2. ELOQUENT MODELS
    // =========================================================================
    echo "\n2. Membuat Eloquent Models...\n";

    writeProjectFile($basePath, 'app/Models/Pegawai.php', <<<'EOD'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'satuan_kerja',
    ];

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }
}
EOD
    );

    writeProjectFile($basePath, 'app/Models/Kegiatan.php', <<<'EOD'
<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $fillable = [
        'kode_kegiatan',
        'nama',
        'keterangan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'lat',
        'lng',
        'radius',
        'status',
        'aktif_foto',
        'validasi_gps',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'lat' => 'float',
        'lng' => 'float',
        'radius' => 'integer',
        'aktif_foto' => 'boolean',
        'validasi_gps' => 'boolean',
    ];

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Evaluasi status link kegiatan: ACTIVE | UPCOMING | ENDED
     */
    public function evaluateLinkState(): string
    {
        if ($this->status === 'Selesai') {
            return 'ENDED';
        }
        if ($this->status === 'Terjadwal') {
            return 'UPCOMING';
        }

        $now = Carbon::now('Asia/Jakarta');
        $date = $this->tanggal->format('Y-m-d');
        $start = Carbon::parse("{$date} {$this->jam_mulai}", 'Asia/Jakarta');
        $end = Carbon::parse("{$date} {$this->jam_selesai}", 'Asia/Jakarta');

        if ($now->lt($start)) {
            return 'UPCOMING';
        }
        if ($now->gt($end)) {
            return 'ENDED';
        }

        return 'ACTIVE';
    }
}
EOD
    );

    writeProjectFile($basePath, 'app/Models/Absensi.php', <<<'EOD'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $fillable = [
        'kegiatan_id',
        'pegawai_id',
        'waktu_absen',
        'jarak_meter',
        'lat',
        'lng',
        'dalam_radius',
        'metode_foto',
        'foto_path',
        'ttd_path',
    ];

    protected $casts = [
        'waktu_absen' => 'datetime',
        'dalam_radius' => 'boolean',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}
EOD
    );

    // =========================================================================
    // 3. SEEDER ADMIN & DATA CONTOH
    // =========================================================================
    echo "\n3. Membuat Seeder Admin & Data Contoh...\n";

    writeProjectFile($basePath, 'database/seeders/AdminAbsensiSeeder.php', <<<'EOD'
<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAbsensiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::updateOrCreate(
            ['email' => 'admin@kemenagnganjuk.go.id'],
            [
                'name' => 'Admin Kemenag Kab. Nganjuk',
                'password' => Hash::make('KemenagNganjuk2026!'),
            ]
        );

        // 2. Data Pegawai Contoh
        $pegawais = [
            [
                'nip' => '199806082025051008',
                'nama' => 'Kateno',
                'jabatan' => 'Pranata Komputer Ahli Pertama',
                'satuan_kerja' => 'Seksi Pendidikan Madrasah',
            ],
            [
                'nip' => '198503122010011005',
                'nama' => 'Ahmad Fauzi, S.Ag., M.Pd.I',
                'jabatan' => 'Kepala Seksi Bimas Islam',
                'satuan_kerja' => 'Seksi Bimbingan Masyarakat Islam',
            ],
            [
                'nip' => '199207202019032014',
                'nama' => 'Siti Aminah, S.Kom',
                'jabatan' => 'Pranata Komputer Terampil',
                'satuan_kerja' => 'Subbagian Tata Usaha',
            ],
            [
                'nip' => '197911042005011003',
                'nama' => 'Drs. H. Budi Santoso, M.Pd',
                'jabatan' => 'Pengawas Madrasah Ahli Madya',
                'satuan_kerja' => 'Pokjawas Madrasah',
            ],
        ];

        foreach ($pegawais as $item) {
            Pegawai::updateOrCreate(['nip' => $item['nip']], $item);
        }

        // 3. Data Kegiatan Contoh (kode_kegiatan acak & unik)
        if (!Kegiatan::where('nama', 'Apel Pagi & Pembinaan Pegawai')->exists()) {
            do {
                $kodeContoh = 'KEG-' . strtoupper(Str::random(8));
            } while (Kegiatan::where('kode_kegiatan', $kodeContoh)->exists());

            Kegiatan::create([
                'kode_kegiatan' => $kodeContoh,
                'nama' => 'Apel Pagi & Pembinaan Pegawai',
                'keterangan' => 'Silakan isi data kehadiran dengan benar',
                'tanggal' => now('Asia/Jakarta')->toDateString(),
                'jam_mulai' => '06:00',
                'jam_selesai' => '23:59',
                'lokasi' => 'Alun-Alun Nganjuk',
                'lat' => -7.6051000,
                'lng' => 111.9035000,
                'radius' => 100,
                'status' => 'Aktif',
                'aktif_foto' => true,
                'validasi_gps' => true,
            ]);
        }
    }
}
EOD
    );

    // =========================================================================
    // 4. CONTROLLERS
    // =========================================================================
    echo "\n4. Membuat Controllers...\n";

    writeProjectFile($basePath, 'app/Http/Controllers/AdminAuthController.php', <<<'EOD'
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
EOD
    );

    writeProjectFile($basePath, 'app/Http/Controllers/AbsensiPublicController.php', <<<'EOD'
<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AbsensiPublicController extends Controller
{
    public function showForm(string $kode)
    {
        $kegiatan = Kegiatan::where('kode_kegiatan', $kode)->first();
        $linkState = $kegiatan ? $kegiatan->evaluateLinkState() : 'NOT_FOUND';

        return view('form_absensi', [
            'kegiatan' => $kegiatan,
            'linkState' => $linkState,
        ]);
    }

    public function lookupPegawai(string $nip)
    {
        $cleanNip = preg_replace('/\D/', '', $nip) ?? '';
        $pegawai = Pegawai::where('nip', $cleanNip)->first();

        if (!$pegawai) {
            return response()->json([
                'found' => false,
                'message' => 'NIP tidak terdaftar pada data pegawai.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'data' => [
                'nip' => $pegawai->nip,
                'nama' => $pegawai->nama,
                'jabatan' => $pegawai->jabatan,
                'satker' => $pegawai->satuan_kerja,
            ],
        ]);
    }

    public function store(Request $request, string $kode)
    {
        $kegiatan = Kegiatan::where('kode_kegiatan', $kode)->first();
        if (!$kegiatan) {
            return response()->json(['message' => 'Kegiatan tidak ditemukan.'], 404);
        }

        $state = $kegiatan->evaluateLinkState();
        if ($state !== 'ACTIVE') {
            return response()->json([
                'message' => $state === 'UPCOMING'
                    ? 'Kegiatan belum dimulai. Absensi belum dibuka.'
                    : 'Waktu absensi untuk kegiatan ini telah berakhir.',
            ], 403);
        }

        $validated = $request->validate([
            'nip' => ['required', 'digits:18'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'metode_foto' => ['required', 'in:Selfie GPS,Upload Foto,Tanpa Foto'],
            'foto_base64' => [$kegiatan->aktif_foto ? 'required' : 'nullable', 'string'],
            'ttd_base64' => ['required', 'string'],
        ]);

        $pegawai = Pegawai::where('nip', $validated['nip'])->first();
        if (!$pegawai) {
            return response()->json(['message' => 'NIP tidak terdaftar pada data pegawai.'], 422);
        }

        // Cek apakah pegawai sudah absen di kegiatan ini
        $alreadyExists = Absensi::where('kegiatan_id', $kegiatan->id)
            ->where('pegawai_id', $pegawai->id)
            ->exists();

        if ($alreadyExists) {
            return response()->json(['message' => 'Anda sudah mengisi absensi untuk kegiatan ini.'], 409);
        }

        // Validasi jarak GPS server-side (rumus Haversine)
        $jarak = 0;
        $dalamRadius = true;

        if ($kegiatan->validasi_gps) {
            if (!isset($validated['lat'], $validated['lng'])) {
                return response()->json(['message' => 'Koordinat GPS wajib dikirim.'], 422);
            }

            $jarak = $this->haversineMeters(
                (float) $kegiatan->lat,
                (float) $kegiatan->lng,
                (float) $validated['lat'],
                (float) $validated['lng']
            );
            $dalamRadius = $jarak <= $kegiatan->radius;

            if (!$dalamRadius) {
                return response()->json([
                    'message' => "Posisi Anda berada di luar radius absensi ({$jarak}m dari maksimal {$kegiatan->radius}m).",
                ], 422);
            }
        }

        // Simpan file foto & tanda tangan ke storage/app/public
        $fotoPath = null;
        if ($kegiatan->aktif_foto && !empty($validated['foto_base64'])) {
            $fotoPath = $this->saveBase64Image(
                $validated['foto_base64'],
                "absensi/{$kegiatan->kode_kegiatan}/foto",
                $pegawai->nip
            );
        }

        $ttdPath = $this->saveBase64Image(
            $validated['ttd_base64'],
            "absensi/{$kegiatan->kode_kegiatan}/ttd",
            $pegawai->nip
        );

        $absensi = Absensi::create([
            'kegiatan_id' => $kegiatan->id,
            'pegawai_id' => $pegawai->id,
            'waktu_absen' => Carbon::now('Asia/Jakarta'),
            'jarak_meter' => $jarak,
            'lat' => $validated['lat'] ?? null,
            'lng' => $validated['lng'] ?? null,
            'dalam_radius' => $dalamRadius,
            'metode_foto' => $kegiatan->aktif_foto ? $validated['metode_foto'] : 'Tanpa Foto',
            'foto_path' => $fotoPath,
            'ttd_path' => $ttdPath,
        ]);

        return response()->json([
            'message' => 'Absensi berhasil disimpan!',
            'data' => $absensi,
        ], 201);
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return (int) round($earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    private function saveBase64Image(string $base64, string $folder, string $prefix): string
    {
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
            abort(422, 'Format gambar base64 tidak valid.');
        }

        $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $binary = base64_decode(substr($base64, strpos($base64, ',') + 1), true);
        if ($binary === false) {
            abort(422, 'Gagal memproses file gambar.');
        }

        $filename = "{$folder}/{$prefix}_" . Str::random(8) . ".{$ext}";
        Storage::disk('public')->put($filename, $binary);

        return $filename;
    }
}
EOD
    );

    writeProjectFile($basePath, 'app/Http/Controllers/AdminKegiatanController.php', <<<'EOD'
<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminKegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::withCount('absensis')
            ->latest('tanggal')
            ->latest('id')
            ->get();

        return response()->json(['data' => $kegiatans]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'lokasi' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'radius' => ['required', 'integer', 'min:25', 'max:5000'],
            'status' => ['required', 'in:Aktif,Terjadwal,Selesai'],
            'aktif_foto' => ['boolean'],
            'validasi_gps' => ['boolean'],
        ]);

        // Generate kode kegiatan acak 8 karakter & pastikan unik di database
        do {
            $kode = 'KEG-' . strtoupper(Str::random(8));
        } while (Kegiatan::where('kode_kegiatan', $kode)->exists());

        $data['kode_kegiatan'] = $kode;
        $data['aktif_foto'] = $request->boolean('aktif_foto', true);
        $data['validasi_gps'] = $request->boolean('validasi_gps', true);

        $kegiatan = Kegiatan::create($data);

        return response()->json([
            'message' => 'Kegiatan berhasil dibuat.',
            'data' => $kegiatan,
        ], 201);
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'lokasi' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'radius' => ['required', 'integer', 'min:25', 'max:5000'],
            'status' => ['required', 'in:Aktif,Terjadwal,Selesai'],
            'aktif_foto' => ['boolean'],
            'validasi_gps' => ['boolean'],
        ]);

        $kegiatan->update($data);

        return response()->json([
            'message' => 'Kegiatan berhasil diperbarui.',
            'data' => $kegiatan,
        ]);
    }

    public function toggleOption(Request $request, Kegiatan $kegiatan)
    {
        $field = $request->validate([
            'field' => ['required', 'in:aktif_foto,validasi_gps'],
        ])['field'];

        $kegiatan->update([$field => !$kegiatan->{$field}]);

        return response()->json(['data' => $kegiatan]);
    }

    public function toggleStatus(Kegiatan $kegiatan)
    {
        $order = ['Aktif', 'Terjadwal', 'Selesai'];
        $currentIndex = array_search($kegiatan->status, $order, true);
        $next = $order[(($currentIndex === false ? 0 : $currentIndex) + 1) % count($order)];

        $kegiatan->update(['status' => $next]);

        return response()->json(['data' => $kegiatan]);
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();

        return response()->json(['message' => 'Kegiatan berhasil dihapus.']);
    }
}
EOD
    );

    writeProjectFile($basePath, 'app/Http/Controllers/AdminPegawaiController.php', <<<'EOD'
<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPegawaiController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Pegawai::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => ['required', 'digits:18', 'unique:pegawais,nip'],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'satuan_kerja' => ['required', 'string', 'max:255'],
        ]);

        $pegawai = Pegawai::create($data);

        return response()->json([
            'message' => 'Pegawai berhasil ditambahkan.',
            'data' => $pegawai,
        ], 201);
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $data = $request->validate([
            'nip' => ['required', 'digits:18', Rule::unique('pegawais', 'nip')->ignore($pegawai->id)],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'satuan_kerja' => ['required', 'string', 'max:255'],
        ]);

        $pegawai->update($data);

        return response()->json([
            'message' => 'Data pegawai berhasil diperbarui.',
            'data' => $pegawai,
        ]);
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();

        return response()->json(['message' => 'Pegawai berhasil dihapus.']);
    }

    public function bulkDelete(Request $request)
    {
        $nips = $request->validate([
            'nips' => ['required', 'array', 'min:1'],
            'nips.*' => ['string'],
        ])['nips'];

        $deleted = Pegawai::whereIn('nip', $nips)->delete();

        return response()->json(['message' => "{$deleted} pegawai berhasil dihapus."]);
    }

    /**
     * Endpoint penerima hasil parsing SheetJS dari modal Impor XLSX.
     */
    public function importBatch(Request $request)
    {
        $validated = $request->validate([
            'dup_mode' => ['required', 'in:update,skip'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.nip' => ['required', 'digits:18'],
            'rows.*.nama' => ['required', 'string'],
            'rows.*.jabatan' => ['required', 'string'],
            'rows.*.satuan_kerja' => ['required', 'string'],
        ]);

        $added = 0;
        $updated = 0;

        foreach ($validated['rows'] as $row) {
            $existing = Pegawai::where('nip', $row['nip'])->first();
            if ($existing) {
                if ($validated['dup_mode'] === 'update') {
                    $existing->update([
                        'nama' => $row['nama'],
                        'jabatan' => $row['jabatan'],
                        'satuan_kerja' => $row['satuan_kerja'],
                    ]);
                    $updated++;
                }
            } else {
                Pegawai::create($row);
                $added++;
            }
        }

        return response()->json([
            'message' => "Impor selesai: {$added} baru, {$updated} diperbarui.",
            'added' => $added,
            'updated' => $updated,
        ]);
    }
}
EOD
    );

    writeProjectFile($basePath, 'app/Http/Controllers/AdminLaporanController.php', <<<'EOD'
<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Storage;

class AdminLaporanController extends Controller
{
    public function show(Kegiatan $kegiatan)
    {
        $pegawais = Pegawai::orderBy('nama')->get();
        $absensis = Absensi::where('kegiatan_id', $kegiatan->id)
            ->get()
            ->keyBy('pegawai_id');

        $rows = $pegawais->map(function (Pegawai $p) use ($absensis) {
            $rec = $absensis->get($p->id);

            return [
                'pegawai_id' => $p->id,
                'nip' => $p->nip,
                'nama' => $p->nama,
                'jabatan' => $p->jabatan,
                'satuan_kerja' => $p->satuan_kerja,
                'sudah_absen' => (bool) $rec,
                'absensi' => $rec ? [
                    'id' => $rec->id,
                    'waktu' => $rec->waktu_absen->format('d/m/Y H:i:s') . ' WIB',
                    'jarak_meter' => $rec->jarak_meter,
                    'dalam_radius' => $rec->dalam_radius,
                    'metode_foto' => $rec->metode_foto,
                    'foto_url' => $rec->foto_path ? Storage::url($rec->foto_path) : null,
                    'ttd_url' => Storage::url($rec->ttd_path),
                ] : null,
            ];
        });

        $total = $pegawais->count();
        $hadir = $absensis->count();

        return response()->json([
            'kegiatan' => $kegiatan,
            'kpi' => [
                'total' => $total,
                'hadir' => $hadir,
                'belum' => max(0, $total - $hadir),
                'persen' => $total > 0 ? (int) round(($hadir / $total) * 100) : 0,
            ],
            'rows' => $rows,
        ]);
    }
}
EOD
    );

    // =========================================================================
    // 5. HALAMAN LOGIN ADMIN (BLADE)
    // =========================================================================
    echo "\n5. Membuat Halaman Login Admin...\n";

    writeProjectFile($basePath, 'resources/views/auth/login.blade.php', <<<'BLADE'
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
BLADE
    );

    // =========================================================================
    // 6. UPDATE ROUTES (routes/web.php) DENGAN BACKUP & IDEMPOTENCY GUARD
    // =========================================================================
    echo "\n6. Memperbarui routes/web.php...\n";

    $routesPath = $basePath . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'web.php';
    $startMarker = '// === BEGIN ABSENSI KEMENAG ROUTES ===';
    $endMarker   = '// === END ABSENSI KEMENAG ROUTES ===';

    $existingRoutes = file_exists($routesPath) ? (string) file_get_contents($routesPath) : "<?php\n";

    // Hapus blok lama dulu (di memori) untuk mengecek apakah Route facade sudah di-import di luar blok
    $routesWithoutBlock = $existingRoutes;
    if (str_contains($existingRoutes, $startMarker) && str_contains($existingRoutes, $endMarker)) {
        $pattern = '/' . preg_quote($startMarker, '/') . '.*?' . preg_quote($endMarker, '/') . '/s';
        $routesWithoutBlock = (string) preg_replace($pattern, '', $existingRoutes);
    }

    $routeImportLine = str_contains($routesWithoutBlock, 'use Illuminate\Support\Facades\Route;')
        ? ''
        : "use Illuminate\\Support\\Facades\\Route;\n";

    $routeBlock = <<<ROUTES

// === BEGIN ABSENSI KEMENAG ROUTES ===
use App\Http\Controllers\AbsensiPublicController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminKegiatanController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminPegawaiController;
{$routeImportLine}
// 1. Halaman & API Publik (Form Absensi Peserta)
Route::get('/absen/{kode}', [AbsensiPublicController::class, 'showForm'])->name('absensi.form');
Route::get('/api/pegawai/lookup/{nip}', [AbsensiPublicController::class, 'lookupPegawai'])->name('absensi.lookup');
Route::post('/api/absen/{kode}', [AbsensiPublicController::class, 'store'])->name('absensi.store');

// 2. Autentikasi Admin (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
});

// 3. Panel Admin & API (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin_absensi'))->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Manajemen Kegiatan
    Route::get('/api/kegiatan', [AdminKegiatanController::class, 'index']);
    Route::post('/api/kegiatan', [AdminKegiatanController::class, 'store']);
    Route::put('/api/kegiatan/{kegiatan}', [AdminKegiatanController::class, 'update']);
    Route::patch('/api/kegiatan/{kegiatan}/toggle-option', [AdminKegiatanController::class, 'toggleOption']);
    Route::patch('/api/kegiatan/{kegiatan}/toggle-status', [AdminKegiatanController::class, 'toggleStatus']);
    Route::delete('/api/kegiatan/{kegiatan}', [AdminKegiatanController::class, 'destroy']);

    // Manajemen Pegawai & Impor XLSX
    Route::get('/api/pegawai', [AdminPegawaiController::class, 'index']);
    Route::post('/api/pegawai', [AdminPegawaiController::class, 'store']);
    Route::put('/api/pegawai/{pegawai}', [AdminPegawaiController::class, 'update']);
    Route::delete('/api/pegawai/{pegawai}', [AdminPegawaiController::class, 'destroy']);
    Route::post('/api/pegawai/bulk-delete', [AdminPegawaiController::class, 'bulkDelete']);
    Route::post('/api/pegawai/import', [AdminPegawaiController::class, 'importBatch']);

    // Laporan Kehadiran
    Route::get('/api/laporan/{kegiatan}', [AdminLaporanController::class, 'show']);
});
// === END ABSENSI KEMENAG ROUTES ===
ROUTES;

    if (file_exists($routesPath)) {
        $backupPath = $routesPath . '.bak_' . date('Ymd_His');
        copy($routesPath, $backupPath);
        echo " [BK]  Backup routes dibuat: routes/" . basename($backupPath) . "\n";
    }

    if (str_contains($existingRoutes, $startMarker) && str_contains($existingRoutes, $endMarker)) {
        // Ganti blok lama agar idempoten saat script dijalankan ulang
        $pattern = '/' . preg_quote($startMarker, '/') . '.*?' . preg_quote($endMarker, '/') . '/s';
        $updatedRoutes = preg_replace($pattern, trim($routeBlock), $existingRoutes);
    } else {
        $updatedRoutes = rtrim($existingRoutes) . "\n" . $routeBlock . "\n";
    }

    writeProjectFile($basePath, 'routes/web.php', (string) $updatedRoutes);

    // =========================================================================
    // 7. SALIN OTOMATIS form_absensi.html & admin_absensi.html JIKA ADA DI ROOT
    // =========================================================================
    echo "\n7. Memeriksa file UI HTML di root project...\n";

    $htmlMap = [
        'form_absensi.html' => 'resources/views/form_absensi.blade.php',
        'admin_absensi.html' => 'resources/views/admin_absensi.blade.php',
    ];

    foreach ($htmlMap as $src => $dest) {
        $srcFull = $basePath . DIRECTORY_SEPARATOR . $src;
        if (file_exists($srcFull)) {
            $html = (string) file_get_contents($srcFull);
            if (!str_contains($html, 'csrf-token')) {
                $html = str_replace(
                    '</head>',
                    "  <meta name=\"csrf-token\" content=\"{{ csrf_token() }}\">\n</head>",
                    $html
                );
            }
            writeProjectFile($basePath, $dest, $html);
        } else {
            echo " [INFO] {$src} belum ada di root. Salin manual ke {$dest} nanti.\n";
        }
    }

    // =========================================================================
    // RINGKASAN LANGKAH BERIKUTNYA
    // =========================================================================
    echo "\n====================================================================\n";
    echo " INSTALASI SELESAI! Jalankan perintah berikut di terminal:\n";
    echo "====================================================================\n";
    echo "  1. Pastikan konfigurasi DB MySQL di file .env sudah benar.\n";
    echo "  2. php artisan migrate\n";
    echo "  3. php artisan db:seed --class=AdminAbsensiSeeder\n";
    echo "  4. php artisan storage:link\n";
    echo "  5. php artisan serve\n\n";
    echo " Akses Aplikasi:\n";
    echo "  - Login Admin   : http://127.0.0.1:8000/admin/login\n";
    echo "    Email         : admin@kemenagnganjuk.go.id\n";
    echo "    Password      : KemenagNganjuk2026!\n";
    echo "  - Panel Admin   : http://127.0.0.1:8000/admin\n";
    echo "  - Form Absensi  : http://127.0.0.1:8000/absen/{kode_kegiatan}\n";
    echo "====================================================================\n\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "\n[ERR] Terjadi kesalahan: " . $e->getMessage() . "\n");
    exit(1);
}