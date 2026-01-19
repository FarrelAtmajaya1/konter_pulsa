<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use App\Models\Provider;


class ProductController extends Controller
{

    public function index(Request $request)
    {
        // Ambil parameter filter dari query string (URL):
        // q        : keyword pencarian (nama produk / nominal / nama provider)
        // type     : tipe produk (pulsa / data / e_wallet)
        // provider : id provider (provider_id)
        $q = trim((string) $request->get('q'));
        $type = $request->get('type');
        $provider = $request->get('provider'); // provider_id

        // Query daftar produk untuk halaman index (list produk)
        $products = Product::query()

            // with('provider') = ikut ambil data provider terkait (relasi),
            // supaya di view bisa tampilkan nama provider tanpa query tambahan berulang
            ->with('provider')

            // when($type, ...) = filter type hanya jika user memilih type (tidak kosong)
            ->when($type, fn($qq) => $qq->where('type', $type))

            // when($provider, ...) = filter provider hanya jika user memilih provider (tidak kosong)
            ->when($provider, fn($qq) => $qq->where('provider_id', $provider))

            // Filter keyword q jika q tidak kosong string ('')
            // q akan dicari pada:
            // - name (nama produk)
            // - nominal
            // - nama provider (melalui relasi provider)
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('nominal', 'like', "%{$q}%")
                        ->orWhereHas('provider', fn($p) => $p->where('name', 'like', "%{$q}%"));
                });
            })

            // latest() = urutkan dari data terbaru (biasanya created_at paling baru)
            ->latest()

            // paginate(15) = tampilkan 15 data per halaman
            ->paginate(15)

            // withQueryString() = saat pindah halaman pagination,
            // semua filter tetap ikut terbawa (q/type/provider tidak hilang)
            ->withQueryString();

        // Ambil semua provider untuk dropdown filter di halaman index
        // orderBy('type') lalu orderBy('name') supaya tampilan dropdown rapi per jenis provider dan nama
        $providers = \App\Models\Provider::query()->orderBy('type')->orderBy('name')->get();

        // Kirim data ke view admin.products.index:
        // - products  : list produk + pagination
        // - providers : daftar provider untuk dropdown filter
        return view('admin.products.index', compact('products', 'providers'));
    }


    public function create()
    {
        // Ambil daftar provider untuk dropdown pada form tambah produk
        // Diurutkan berdasarkan nama agar mudah dipilih
        $providers = Provider::orderBy('name')->get();

        // Tampilkan halaman form create produk
        return view('admin.products.create', compact('providers'));
    }

    public function store(Request $request)
    {
        // Validasi input saat menambah produk baru
        $data = $request->validate([
            // nama produk wajib, string, maksimal 255
            'name' => ['required', 'string', 'max:255'],

            // type wajib dan hanya boleh: pulsa, data, e_wallet
            'type' => ['required', 'in:pulsa,data,e_wallet'],

            /**
             * provider_id wajib dan harus valid:
             * - harus ada (exists) di tabel konter_providers kolom id
             * - dan harus sesuai type yang dipilih user
             *
             * Contoh:
             * - kalau type = pulsa, maka provider yang dipilih juga harus provider bertipe pulsa
             * Ini mencegah user memilih provider yang salah kategori.
             */
            'provider_id' => [
                'required',
                Rule::exists('konter_providers', 'id')->where(fn($q) => $q->where('type', $request->input('type')))
            ],

            // nominal wajib integer minimal 1 (tidak boleh 0 atau minus)
            'nominal' => ['required', 'integer', 'min:1'],

            // price (harga jual) wajib integer minimal 0
            'price' => ['required', 'integer', 'min:0'],

            // modal (harga modal) wajib integer minimal 0
            'modal' => ['required', 'integer', 'min:0'],

            // stock (stok) wajib integer minimal 0
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        // Simpan produk baru ke database menggunakan data hasil validasi
        Product::create($data);

        // Kembali ke halaman list produk dengan pesan sukses
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }


    public function edit($id)
    {
        // Ambil data produk berdasarkan id
        // findOrFail: kalau tidak ketemu, otomatis 404
        $product = Product::findOrFail($id);

        // Ambil daftar provider untuk dropdown pada form edit
        $providers = Provider::orderBy('name')->get();

        // Tampilkan halaman edit produk dengan data produk & list provider
        return view('admin.products.edit', compact('product', 'providers'));
    }

    public function update(Request $request, $id)
    {
        // Ambil produk yang akan diupdate
        // pakai full namespace \App\Models\Product tapi fungsinya sama dengan Product::...
        $product = \App\Models\Product::findOrFail($id);

        // Validasi input saat update produk (aturan sama seperti saat store)
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:pulsa,data,e_wallet'],
            'provider_id' => [
                'required',
                Rule::exists('konter_providers', 'id')->where(fn($q) => $q->where('type', $request->input('type')))
            ],
            'nominal' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'integer', 'min:0'],
            'modal' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        // Update data produk dengan data hasil validasi
        $product->update($data);

        // Kembali ke list produk dengan pesan sukses
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diubah.');
    }


    public function destroy($id)
    {
        // Hapus produk berdasarkan id:
        // - findOrFail memastikan produk ada
        // - delete menghapus record dari database
        Product::findOrFail($id)->delete();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
