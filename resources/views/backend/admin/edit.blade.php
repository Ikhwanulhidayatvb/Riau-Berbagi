@extends('backend.app')

@section('title', 'Edit User')

@section('content')
<div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Edit Data User
    </h2>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-xl">

        <form method="POST" action="{{ route('admin.update', $users->id) }}">
            @csrf
            @method('PUT')

            {{-- NAMA (READ ONLY) --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nama
                </label>
                <input type="text" value="{{ $users->name }}" disabled
                    class="w-full rounded-lg bg-gray-200 text-gray-700 cursor-not-allowed px-3 py-2">
            </div>

            {{-- EMAIL (READ ONLY) --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Email
                </label>
                <input type="text" value="{{ $users->email }}" disabled
                    class="w-full rounded-lg bg-gray-200 text-gray-700 cursor-not-allowed px-3 py-2">
            </div>

            {{-- ROLE --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Role
                </label>
                <select name="role" class="select select-bordered w-full">
                    <option value="user" {{ $users->role === 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ $users->role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- RESET PASSWORD --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Reset Password (Opsional)
                </label>
                <input type="password" name="password"
                    placeholder="Kosongkan jika tidak diubah"
                    class="w-full rounded-lg border px-3 py-2">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-between mt-6">
                <a href="{{ route('admin') }}" class="btn btn-warning btn-sm">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary btn-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
