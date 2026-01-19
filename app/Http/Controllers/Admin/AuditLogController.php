<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        // Path file log Laravel default: storage/logs/laravel.log
        $path = storage_path('logs/laravel.log');

        // Jika file log ada, ambil 2000 baris terakhir (biar ringan, tidak baca semua file).
        // Jika tidak ada, $lines jadi array kosong.
        $lines = file_exists($path) ? $this->tail($path, 2000) : [];

        // $entries = kumpulan data log yang sudah di-parse jadi bentuk array rapih
        $entries = [];

        // Loop setiap baris log (dibalik dulu urutannya untuk memproses dari bagian akhir)
        foreach (array_reverse($lines) as $line) {

            // parseLine() mengubah 1 baris log string menjadi array:
            // contoh output: ['ts' => '...', 'event' => 'status_update', 'trx_type' => 'pulsa', ...]
            $parsed = $this->parseLine($line);

            // Jika baris tidak cocok format log yang diharapkan, skip
            if (!$parsed) continue;

            // Hanya ambil event yang relevan untuk audit ini:
            // - status_update : perubahan status transaksi
            // - trx_create    : transaksi baru dibuat
            if (!in_array($parsed['event'], ['status_update', 'trx_create'])) continue;

            // Jika lolos, simpan ke daftar entries
            $entries[] = $parsed;
        }

        // Ambil parameter filter dari query string (URL):
        // q     : keyword umum
        // kasir : filter nama kasir/pemilik transaksi
        // actor : filter nama pelaku aksi
        // type  : tipe transaksi (pulsa/listrik/dll)
        // from  : tanggal mulai
        // to    : tanggal akhir
        $q = trim((string) $request->get('q', ''));
        $kasirName = trim((string) $request->get('kasir', ''));
        $actorName = trim((string) $request->get('actor', ''));
        $type = (string) $request->get('type', '');
        $from = $request->get('from');
        $to = $request->get('to');

        // Filter utama terhadap $entries menggunakan beberapa aturan:
        // 1) filter type transaksi
        // 2) filter rentang tanggal from-to
        // 3) filter keyword q (mencari di beberapa field sekaligus)
        $filtered = array_filter($entries, function ($e) use ($q, $type, $from, $to) {

            // Jika user memilih type, hanya data dengan trx_type sama yang ditampilkan
            if ($type && ($e['trx_type'] ?? null) !== $type) return false;

            // Jika filter "from" diisi:
            // - $e['ts'] adalah timestamp dari log
            // - startOfDay() = jam 00:00 agar mencakup seluruh hari itu
            // - jika timestamp log lebih awal dari tanggal from => buang
            if ($from) {
                $dt = Carbon::parse($e['ts']);
                if ($dt->lt(Carbon::parse($from)->startOfDay())) return false;
            }

            // Jika filter "to" diisi:
            // - endOfDay() = jam 23:59 agar mencakup seluruh hari itu
            // - jika timestamp log lebih akhir dari tanggal to => buang
            if ($to) {
                $dt = Carbon::parse($e['ts']);
                if ($dt->gt(Carbon::parse($to)->endOfDay())) return false;
            }

            // Jika keyword q diisi:
            // - gabungkan beberapa field penting jadi satu teks panjang (haystack)
            // - lalu cek apakah q ada di dalam teks tersebut (case-insensitive)
            if ($q) {
                $hay = strtolower(
                    ($e['trx_code'] ?? '')
                        . ' ' . ($e['event'] ?? '')
                        . ' ' . ($e['old_status'] ?? '')
                        . ' ' . ($e['new_status'] ?? '')
                        . ' ' . ($e['note'] ?? '')
                );
                if (!str_contains($hay, strtolower($q))) return false;
            }

            // Jika lolos semua pengecekan => data dipertahankan
            return true;
        });

        // array_filter mempertahankan index lama, jadi kita rapihkan index ke 0..n
        $filtered = array_values($filtered);

        // Pagination manual karena sumber data berasal dari array (bukan query DB):
        // - $perPage = jumlah data per halaman
        // - $page    = halaman aktif dari query ?page=...
        // - $slice   = potongan data untuk halaman saat ini
        $perPage = 25;
        $page = max(1, (int) $request->get('page', 1));
        $slice = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        // Kumpulkan semua user id yang muncul di data halaman ini agar bisa diambil namanya dari DB:
        // - actor_id      : id pelaku aksi (misal update status)
        // - owner_user_id : id kasir/pemilik transaksi
        $ids = collect($slice)
            ->pluck('actor_id')
            ->merge(collect($slice)->pluck('owner_user_id'))
            ->filter()   // buang null/kosong
            ->unique()   // unikkan supaya query efisien
            ->values()
            ->all();

        // Buat mapping id => name dari tabel users
        // Hasil contoh: [7 => "Budi", 10 => "Siti"]
        $nameMap = User::whereIn('id', $ids)->pluck('name', 'id');

        // Filter tambahan berdasarkan nama kasir (owner_user_id) jika user mengisi "kasir"
        // (dilakukan setelah $nameMap ada, karena butuh id->name untuk pencocokan)
        if ($kasirName) {
            $slice = array_values(array_filter($slice, function ($e) use ($kasirName, $nameMap) {
                $ownerId = $e['owner_user_id'] ?? null;

                // Ambil nama kasir dari mapping; jika tidak ada, gunakan string kosong
                $nm = $ownerId ? ($nameMap[$ownerId] ?? '') : '';

                // Cocokkan apakah nama kasir mengandung teks yang dicari (case-insensitive)
                return str_contains(strtolower($nm), strtolower($kasirName));
            }));
        }

        // Filter tambahan berdasarkan nama actor (actor_id) jika user mengisi "actor"
        if ($actorName) {
            $slice = array_values(array_filter($slice, function ($e) use ($actorName, $nameMap) {
                $actorId = $e['actor_id'] ?? null;

                // Ambil nama actor dari mapping; jika tidak ada, gunakan string kosong
                $nm = $actorId ? ($nameMap[$actorId] ?? '') : '';

                // Cocokkan apakah nama actor mengandung teks yang dicari (case-insensitive)
                return str_contains(strtolower($nm), strtolower($actorName));
            }));
        }

        // Buat paginator Laravel dari array, agar di Blade bisa pakai pagination seperti biasa ($items->links()):
        // - data halaman ini     : $slice
        // - total setelah filter : count($filtered)
        // - per halaman          : $perPage
        // - halaman aktif        : $page
        // - path & query         : supaya link pagination tetap membawa filter (q/type/from/to/dll)
        $paginator = new LengthAwarePaginator(
            $slice,
            count($filtered),
            $perPage,
            $page,
            ['path' => url()->current(), 'query' => $request->query()]
        );

        // Kirim ke view admin.audit.index:
        // - items   : data audit yang sudah dipaginasi
        // - nameMap : mapping id => name untuk menampilkan nama kasir/actor di tabel
        return view('admin.audit.index', [
            'items' => $paginator,
            'nameMap' => $nameMap,
        ]);
    }

    private function parseLine(string $line): ?array
    {
        // Format umum baris log Laravel yang diharapkan:
        // [2025-12-30 19:00:00] local.INFO: status_update {"trx_type":"pulsa",...}

        // Jika baris tidak diawali "[" maka kemungkinan bukan format log yang kita target -> return null
        if (!str_starts_with($line, '[')) return null;

        // Cari posisi karakter "]" penutup timestamp
        $pos = strpos($line, ']');
        if ($pos === false) return null;

        // Ambil timestamp di dalam [ ... ]
        $ts = substr($line, 1, $pos - 1);

        // Ambil sisa teks setelah "]"
        $rest = trim(substr($line, $pos + 1)); // after ]

        // Di log Laravel biasanya ada pola level seperti:
        // local.INFO: <pesan>
        // Kita cari pemisah ': ' untuk mengambil bagian setelah level log
        $marker = ': ';
        $mpos = strpos($rest, $marker);
        if ($mpos === false) return null;

        // Bagian setelah ": " biasanya berisi nama event + (opsional) JSON context
        $afterLevel = trim(substr($rest, $mpos + strlen($marker)));

        // Default: event dianggap seluruh teks (kalau tidak ada JSON)
        $event = $afterLevel;

        // Context (ctx) akan berisi isi JSON jika ada
        $ctx = [];

        // Cek apakah setelah event ada JSON context, ditandai dengan ' {'
        $jsonPos = strpos($afterLevel, ' {');
        if ($jsonPos !== false) {
            // event = teks sebelum JSON
            $event = trim(substr($afterLevel, 0, $jsonPos));

            // Ambil JSON mulai dari "{" (kita +1 karena posisi yang ditemukan adalah spasi sebelum "{")
            $json = trim(substr($afterLevel, $jsonPos + 1)); // mulai dari "{"

            // Decode JSON menjadi array
            $decoded = json_decode($json, true);

            // Jika decode berhasil dan hasilnya array, simpan ke $ctx
            if (is_array($decoded)) $ctx = $decoded;
        }

        // Gabungkan hasil:
        // - ts & event (selalu ada)
        // - plus seluruh field dari JSON context (jika ada)
        return array_merge([
            'ts' => $ts,
            'event' => $event,
        ], $ctx);
    }

    private function tail(string $filepath, int $lines = 500): array
    {
        // Buka file dalam mode read-binary
        $f = fopen($filepath, 'rb');
        if (!$f) return [];

        // $buffer menampung hasil pembacaan dari belakang file
        $buffer = '';

        // $pos = offset negatif dari akhir file (mulai -1 berarti 1 karakter sebelum EOF)
        $pos = -1;

        // Hitung jumlah baris yang sudah terkumpul (dihitung dari jumlah "\n")
        $lineCount = 0;

        // Pindahkan pointer ke akhir file
        fseek($f, 0, SEEK_END);

        // Ambil ukuran file (jumlah byte)
        $filesize = ftell($f);

        // Loop mundur dari belakang file sampai:
        // - sudah dapat $lines baris, atau
        // - sudah sampai awal file
        while ($filesize + $pos >= 0 && $lineCount < $lines) {
            // Pindahkan pointer sesuai offset dari akhir
            fseek($f, $pos, SEEK_END);

            // Ambil 1 karakter
            $char = fgetc($f);

            // Kalau karakter newline, berarti menemukan batas baris
            if ($char === "\n") $lineCount++;

            // Karena bacanya dari belakang, karakter disusun ke depan buffer
            $buffer = $char . $buffer;

            // Mundur 1 karakter lagi
            $pos--;
        }

        // Tutup file
        fclose($f);

        // Pecah buffer jadi array baris (support Windows/Mac/Linux newline)
        $rows = preg_split("/\r\n|\n|\r/", $buffer);

        // Buang baris kosong/whitespace
        return array_values(array_filter($rows, fn($r) => trim($r) !== ''));
    }
}
