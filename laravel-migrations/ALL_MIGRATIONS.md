# 📦 SEMUA MIGRATIONS - COPY KE LARAVEL PROJECT

Berikut adalah semua file migrations yang perlu dibuat. Copy setiap section ke file terpisah di folder `database/migrations/`

---

## Migration 4: Pengurus

**File:** `2024_01_01_000004_create_pengurus_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->string('jabatan');
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            
            // Indexes
            $table->index('anggota_id');
            $table->index('jabatan');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengurus');
    }
};
```

---

## Migration 5: Karyawan

**File:** `2024_01_01_000005_create_karyawan_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_karyawan')->unique();
            $table->string('nama_lengkap');
            $table->string('nik', 16)->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('nomor_telpon', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('jabatan');
            $table->foreignId('unit_usaha_id')->nullable()->constrained('unit_usaha')->onDelete('set null');
            $table->date('tanggal_bergabung');
            $table->decimal('gaji', 15, 2)->default(0);
            $table->string('foto')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            
            // Indexes
            $table->index('nomor_karyawan');
            $table->index('nama_lengkap');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
```

---

## Migration 6: Unit Usaha

**File:** `2024_01_01_000006_create_unit_usaha_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->string('jenis_usaha');
            $table->text('deskripsi')->nullable();
            $table->string('logo')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->decimal('modal_awal', 15, 2)->default(0);
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
            
            // Indexes
            $table->index('nama_usaha');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_usaha');
    }
};
```

---

## Migration 7: Simpanan Pokok

**File:** `2024_01_01_000007_create_simpanan_pokok_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simpanan_pokok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_transaksi');
            $table->string('metode_pembayaran')->default('Tunai');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('anggota_id');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simpanan_pokok');
    }
};
```

---

## Migration 8: Simpanan Wajib

**File:** `2024_01_01_000008_create_simpanan_wajib_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simpanan_wajib', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_transaksi');
            $table->string('metode_pembayaran')->default('Tunai');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('anggota_id');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simpanan_wajib');
    }
};
```

---

## Migration 9: Simpanan Khusus

**File:** `2024_01_01_000009_create_simpanan_khusus_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simpanan_khusus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_transaksi');
            $table->string('metode_pembayaran')->default('Tunai');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('anggota_id');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simpanan_khusus');
    }
};
```

---

## Migration 10: Simpanan Sukarela

**File:** `2024_01_01_000010_create_simpanan_sukarela_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simpanan_sukarela', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->enum('jenis', ['Setoran', 'Penarikan']);
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_transaksi');
            $table->string('metode_pembayaran')->default('Tunai');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('anggota_id');
            $table->index('jenis');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simpanan_sukarela');
    }
};
```

---

## Migration 11: Transaksi Penjualan

**File:** `2024_01_01_000011_create_transaksi_penjualan_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_usaha_id')->nullable()->constrained('unit_usaha')->onDelete('set null');
            $table->date('tanggal_transaksi');
            $table->decimal('jumlah_penjualan', 15, 2);
            $table->decimal('hpp', 15, 2)->default(0);
            $table->decimal('keuntungan', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('unit_usaha_id');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_penjualan');
    }
};
```

---

## Migration 12: Pengeluaran

**File:** `2024_01_01_000012_create_pengeluaran_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_usaha_id')->nullable()->constrained('unit_usaha')->onDelete('set null');
            $table->string('kategori');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_transaksi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('unit_usaha_id');
            $table->index('kategori');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
    }
};
```

---

## Migration 13: Pendapatan Lain

**File:** `2024_01_01_000013_create_pendapatan_lain_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendapatan_lain', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_usaha_id')->nullable()->constrained('unit_usaha')->onDelete('set null');
            $table->string('sumber');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_transaksi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('unit_usaha_id');
            $table->index('sumber');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendapatan_lain');
    }
};
```

---

## Migration 14: Partisipasi Anggota

**File:** `2024_01_01_000014_create_partisipasi_anggota_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partisipasi_anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->foreignId('unit_usaha_id')->nullable()->constrained('unit_usaha')->onDelete('set null');
            $table->decimal('jumlah_transaksi', 15, 2);
            $table->date('tanggal_transaksi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('anggota_id');
            $table->index('unit_usaha_id');
            $table->index('tanggal_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partisipasi_anggota');
    }
};
```

---

## Migration 15: Komponen SHU

**File:** `2024_01_01_000015_create_komponen_shu_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komponen_shu', function (Blueprint $table) {
            $table->id();
            $table->year('tahun')->unique();
            $table->decimal('cadangan', 5, 2)->default(0);
            $table->decimal('jasa_simpanan', 5, 2)->default(0);
            $table->decimal('jasa_transaksi', 5, 2)->default(0);
            $table->decimal('pengurus_pengawas', 5, 2)->default(0);
            $table->decimal('pegawai', 5, 2)->default(0);
            $table->decimal('dana_pendidikan', 5, 2)->default(0);
            $table->decimal('dana_sosial', 5, 2)->default(0);
            $table->decimal('dana_pengembangan', 5, 2)->default(0);
            $table->timestamps();
            
            // Index
            $table->index('tahun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komponen_shu');
    }
};
```

---

## Migration 16: SHU Anggota

**File:** `2024_01_01_000016_create_shu_anggota_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shu_anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->year('tahun');
            $table->decimal('shu_simpanan', 15, 2)->default(0);
            $table->decimal('shu_transaksi', 15, 2)->default(0);
            $table->decimal('total_shu', 15, 2)->default(0);
            $table->timestamps();
            
            // Indexes
            $table->index('anggota_id');
            $table->index('tahun');
            $table->unique(['anggota_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shu_anggota');
    }
};
```

---

## Migration 17: Pengumuman

**File:** `2024_01_01_000017_create_pengumuman_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('konten');
            $table->string('gambar')->nullable();
            $table->enum('tipe', ['banner', 'info'])->default('info');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->integer('urutan')->default(0);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('tipe');
            $table->index('status');
            $table->index('urutan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
```

---

## Migration 18: Aset Inventaris

**File:** `2024_01_01_000018_create_aset_inventaris_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset_inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset')->unique();
            $table->string('nama_aset');
            $table->string('kategori');
            $table->decimal('nilai_perolehan', 15, 2);
            $table->date('tanggal_perolehan');
            $table->text('deskripsi')->nullable();
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
            
            // Indexes
            $table->index('kode_aset');
            $table->index('kategori');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_inventaris');
    }
};
```

---

## Selesai! ✅

Semua 18 migrations sudah lengkap. 

### Cara Menggunakan:

1. **Buat file baru** untuk setiap migration di folder `database/migrations/`
2. **Copy code** dari setiap section di atas
3. **Jalankan migration:**
   ```bash
   php artisan migrate
   ```

### Jika Ada Error:

```bash
# Rollback
php artisan migrate:rollback

# Fresh (drop all & recreate)
php artisan migrate:fresh

# Check status
php artisan migrate:status
```

### Next Step:

Setelah migrations berhasil, kita lanjut ke **Fase B: Models** dengan relationships lengkap! 🚀
