@extends('backend.app')
@section('title', 'User')

@section('content')
<div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Data User
    </h2>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error mb-4">{{ session('error') }}</div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" action="{{ route('admin') }}" class="mb-4 flex gap-2 max-w-md">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama atau email..."
            class="w-full rounded-lg border px-3 py-2">
        <button class="btn btn-primary btn-sm">Cari</button>
    </form>

    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
        <table class="table w-full">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            <span class="badge {{ $item->role === 'admin' ? 'badge-error' : 'badge-ghost' }}">
                                {{ ucfirst($item->role) }}
                            </span>
                        </td>
                        <td class="flex justify-center gap-2">
                            <a href="{{ route('admin.edit', $item->id) }}"
                                class="btn btn-warning btn-xs">Edit</a>

                            {{-- DELETE --}}
                            @if (auth()->id() !== $item->id)
                                <form action="{{ route('admin.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-error btn-xs">Hapus</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400 italic">Akun ini</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-4">
                            Data user tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
