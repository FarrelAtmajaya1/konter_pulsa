@extends('layouts.admin')

@section('title', 'Admin • Edit User')
@section('header', 'Edit User')
@section('subheader', 'Perbarui informasi user admin atau kasir.')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="text-sm font-medium">Nama</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="input-base mt-1 w-full" required>
                @error('name')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Email</label>
                <input name="email" type="email" value="{{ old('email', $user->email) }}" class="input-base mt-1 w-full"
                    required>
                @error('email')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Role</label>
                <select name="role" class="input-base mt-1 w-full" required>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>admin</option>
                    <option value="kasir" @selected(old('role', $user->role) === 'kasir')>kasir</option>
                </select>
                @error('role')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Password (opsional)</label>
                <input name="password" type="password" class="input-base mt-1 w-full" placeholder="Isi jika ingin reset">
                @error('password')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <x-button variant="primary">Update</x-button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
