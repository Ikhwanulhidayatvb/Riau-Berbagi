@extends('backend.app')
@section('title', 'Category')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Category Campaign
        </h2>

        {{-- Flash --}}
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error mb-4">{{ session('error') }}</div>
        @endif

        <a href="{{ route('category.create') }}" class="btn btn-primary btn-sm mb-4">Tambah Category</a>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Icon</th>
                        <th>Judul</th>
                        <th>Slug</th>
                        <th class="w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($category as $item)
                        @php
                            $icon = $item->file;
                            $isFull = \Illuminate\Support\Str::startsWith($icon, ['http://', 'https://']);
                            $iconUrl = $icon ? ($isFull ? $icon : asset('img/' . $icon)) : null;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($iconUrl)
                                    <img src="{{ $iconUrl }}" alt="{{ $item->title }}"
                                        class="w-10 h-10 object-cover rounded border">
                                @else
                                    <div
                                        class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center text-[10px] text-gray-500">
                                        No Img
                                    </div>
                                @endif
                            </td>
                            <td class="font-medium">{{ $item->title }}</td>
                            <td class="text-xs text-gray-500 font-mono">{{ $item->slug }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('category.edit', $item->id) }}"
                                        class="btn btn-warning btn-xs">Edit</a>
                                    <form action="{{ route('category.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <form action="{{ route('category.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-error btn-xs">Delete</button>
                                        </form>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-400 py-6">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Jika controller pakai paginate() --}}
        @if ($category instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="mt-4">
                {{ $category->links() }}
            </div>
        @endif
    </div>
@endsection
