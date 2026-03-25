@section('title')
    {{ 'Withdraw' }}
@endsection
@extends('backend.app')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Request Withdraw
        </h2>

        {{-- Flash success/error --}}
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error mb-4">{{ session('error') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Nominal</th>
                        <th>E-Wallet</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($withdraw as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ optional($item->created_at)->format('d M Y H:i') }}</td>
                            <td>{{ $item->name }}</td>
                            <td>Rp {{ number_format((int) $item->nominal, 0, ',', '.') }}</td>
                            <td>{{ $item->ewallet ?? '—' }}</td>
                            <td>{{ $item->nohp ?? '—' }}</td>
                            <td>
                                @if ((int) $item->status === 1)
                                    <span class="badge badge-success">Success</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('d.withdraw.edit', ['id' => $item->id]) }}" class="btn btn-primary btn-sm">
                                    Update
                                </a>
                                @if ((int) $item->status === 0)
                                    <form method="POST" action="{{ route('d.withdraw.update', ['id' => $item->id]) }}"
                                        class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="1">
                                        <button class="btn btn-success btn-sm"
                                            onclick="return confirm('Setujui & tandai sudah cair?')">
                                            Setujui
                                        </button>
                                    </form>
                                @else
                                    <span class="badge badge-success align-middle">Sudah cair</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-gray-500">Belum ada request withdraw.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
