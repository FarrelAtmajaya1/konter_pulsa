@extends('layouts.admin')

@section('title', 'Admin • Create User')
@section('header', 'Tambah User')
@section('subheader', 'Buat user admin atau kasir baru.')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-medium">Nama</label>
                <input name="name" value="{{ old('name') }}" class="input-base mt-1 w-full" required>
                @error('name')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" class="input-base mt-1 w-full" required>
                @error('email')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Role</label>
                <select name="role" class="input-base mt-1 w-full" required>
                    <option value="admin">admin</option>
                    <option value="kasir" selected>kasir</option>
                </select>
                @error('role')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Password</label>
                <input name="password" type="password" class="input-base mt-1 w-full" required>
                @error('password')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <x-button variant="primary">Simpan</x-button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
