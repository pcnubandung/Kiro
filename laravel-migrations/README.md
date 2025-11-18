# 📦 LARAVEL MIGRATIONS - KOPERASI NU VIBES

## Cara Menggunakan

1. **Copy semua file migrations** ke folder `database/migrations/` di Laravel project Anda
2. **Jalankan migrations:**
   ```bash
   php artisan migrate
   ```
3. **Jika ada error, rollback:**
   ```bash
   php artisan migrate:rollback
   ```
4. **Fresh migration (drop all & recreate):**
   ```bash
   php artisan migrate:fresh
   ```

## Urutan Migrations

Migrations akan dijalankan berdasarkan timestamp di nama file. Urutan yang benar:

1. `2024_01_01_000001_create_users_table.php`
2. `2024_01_01_000002_create_koperasi_info_table.php`
3. `2024_01_01_000003_create_anggota_table.php`
4. `2024_01_01_000004_create_pengurus_table.php`
5. `2024_01_01_000005_create_karyawan_table.php`
6. `2024_01_01_000006_create_unit_usaha_table.php`
7. `2024_01_01_000007_create_simpanan_pokok_table.php`
8. `2024_01_01_000008_create_simpanan_wajib_table.php`
9. `2024_01_01_000009_create_simpanan_khusus_table.php`
10. `2024_01_01_000010_create_simpanan_sukarela_table.php`
11. `2024_01_01_000011_create_transaksi_penjualan_table.php`
12. `2024_01_01_000012_create_pengeluaran_table.php`
13. `2024_01_01_000013_create_pendapatan_lain_table.php`
14. `2024_01_01_000014_create_partisipasi_anggota_table.php`
15. `2024_01_01_000015_create_komponen_shu_table.php`
16. `2024_01_01_000016_create_shu_anggota_table.php`
17. `2024_01_01_000017_create_pengumuman_table.php`
18. `2024_01_01_000018_create_aset_inventaris_table.php`

## Total: 18 Tables

Semua tabel sudah include:
- ✅ Primary keys (id)
- ✅ Foreign keys dengan constraints
- ✅ Indexes untuk performance
- ✅ Timestamps (created_at, updated_at)
- ✅ Soft deletes (untuk beberapa tabel)
- ✅ Default values
- ✅ Enum types untuk status

## Setelah Migration

Jangan lupa jalankan seeder untuk data default:
```bash
php artisan db:seed
```
