@extends('backend.app')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Kontak Masuk</h2>

        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>HP</th>
                        <th>Pesan</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($list->currentPage() - 1) * $list->perPage() }}</td>
                            <td>{{ $item->name }}</td>
                            <td><a class="link" href="mailto:{{ $item->email }}">{{ $item->email }}</a></td>
                            <td><a class="link" href="https://wa.me/{{ preg_replace('/\D/', '', $item->phone) }}"
                                    target="_blank">{{ $item->phone }}</a></td>
                            <td class="max-w-[360px] whitespace-pre-wrap">{{ Str::limit($item->message, 160) }}</td>
                            <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.contacts.destroy', $item->id) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-error btn-xs"
                                        onclick="return confirm('Hapus pesan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6">Belum ada pesan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $list->links() }}
        </div>
    </div>
@endsection
