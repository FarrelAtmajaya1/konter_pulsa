
# Paket File Perubahan (Konter Internal)

Isi paket:
- Audit Log untuk Admin (dibaca dari `storage/logs/laravel.log`)
- Filter transaksi Admin berdasarkan **nama kasir** (bukan ID)
- Kasir & Admin bisa update status, setiap perubahan tercatat (audit trail)
- Input `note` (catatan) opsional saat update status

## Cara pakai
1) Extract zip ini di root project Laravel.
2) Overwrite file yang sama path-nya.
3) Jalankan:
   - php artisan optimize:clear
   - php artisan test (opsional)

Catatan: paket ini tidak menambah tabel audit (tanpa ubah struktur DB).
