@extends('layouts.admin')

@section('title', 'Admin • Users')
@section('header', 'Users')
@section('subheader', 'Manajemen user admin dan kasir.')

@section('content')
    <x-card>
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold">Daftar Users</div>
            <a href="{{ route('admin.users.create') }}" class="btn-primary">+ Tambah</a>
        </div>

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex-1 flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="input-base w-full"
                    placeholder="Cari nama / email / role...">
                <button class="btn-secondary" type="submit">Cari</button>
                <a class="btn-secondary" href="{{ route('admin.users.index') }}">Reset</a>
            </form>
        </div>


        <div class="table-base">
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr class="table-row">
                            <td class="px-4 py-3">{{ $u->name }}</td>
                            <td class="px-4 py-3">{{ $u->email }}</td>
                            <td class="px-4 py-3">
                                <x-badge :status="$u->role === 'admin' ? 'success' : 'pending'">{{ strtoupper($u->role) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a class="btn-secondary" href="{{ route('admin.users.edit', $u->id) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.users.destroy', $u->id) }}"
                                    onsubmit="return confirm('Hapus user ini?')">
                                    @csrf @method('DELETE')
                                    <x-button variant="danger" type="submit">Hapus</x-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </x-card>
@endsection
