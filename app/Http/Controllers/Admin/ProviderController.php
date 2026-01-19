<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input filter dari query string (URL):
        // q    : keyword pencarian nama provider
        // type : tipe provider (pulsa / data / e_wallet)
        $q = trim((string) $request->get('q'));
        $type = $request->get('type');

        // Query daftar provider untuk halaman index (list provider)
        $providers = Provider::query()

            // when($type, ...) = filter type hanya jika user memilih type (tidak kosong)
            ->when($type, fn($qq) => $qq->where('type', $type))

            // when($q !== '', ...) = filter keyword hanya jika q tidak kosong string
            // Cari provider berdasarkan name LIKE %q%
            ->when($q !== '', fn($qq) => $qq->where('name', 'like', "%{$q}%"))

            // Urutkan biar rapi:
            // - pertama berdasarkan type
            // - lalu berdasarkan name
            ->orderBy('type')
            ->orderBy('name')

            // paginate(15) = tampilkan 15 data per halaman
            ->paginate(15)

            // withQueryString() = saat pindah halaman pagination,
            // filter q/type tetap terbawa (tidak hilang)
            ->withQueryString();

        // Kirim data ke view admin.providers.index
        // Selain providers, juga kirim 'type' agar view bisa menandai filter yang sedang dipilih
        return view('admin.providers.index', compact('providers', 'type'));
    }


    public function create()
    {
        // Tampilkan halaman form tambah provider
        return view('admin.providers.create');
    }

    public function store(Request $request)
    {
        // Validasi input saat membuat provider baru
        $data = $request->validate([
            // name wajib diisi, maksimal 100 karakter
            'name' => ['required', 'max:100'],

            // type wajib dan hanya boleh: pulsa, data, e_wallet
            'type' => ['required', 'in:pulsa,data,e_wallet'],
        ]);

        // Simpan provider baru ke database
        Provider::create($data);

        // Kembali ke halaman list provider dengan pesan sukses
        return redirect()->route('admin.providers.index')->with('success', 'Provider berhasil dibuat.');
    }

    public function edit($id)
    {
        // Ambil provider yang akan diedit berdasarkan id
        // findOrFail: jika tidak ada, otomatis 404
        $provider = Provider::findOrFail($id);

        // Tampilkan form edit dengan data provider
        return view('admin.providers.edit', compact('provider'));
    }

    public function update(Request $request, $id)
    {
        // Ambil provider yang akan diupdate
        $provider = Provider::findOrFail($id);

        // Validasi input saat update provider (aturan sama seperti store)
        $data = $request->validate([
            'name' => ['required', 'max:100'],
            'type' => ['required', 'in:pulsa,data,e_wallet'],
        ]);

        // Update data provider di database
        $provider->update($data);

        // Kembali ke list provider dengan pesan sukses
        return redirect()->route('admin.providers.index')->with('success', 'Provider berhasil diupdate.');
    }

    public function destroy($id)
    {
        // Hapus provider berdasarkan id:
        // - findOrFail memastikan data ada
        // - delete menghapus record dari database
        Provider::findOrFail($id)->delete();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Provider berhasil dihapus.');
    }
}