@extends('backend.app')
@section('title', 'History Donasi')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-200">History Donasi</h2>

        {{-- Bar atas: filter + hapus semua sesuai filter --}}
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <form method="get" class="mb-4 flex gap-2">
                <select name="status" class="bg-gray-800 border border-gray-600 rounded px-3 py-2 text-sm text-gray-200">
                    <option value="" {{ ($currentStatus ?? '') === '' ? 'selected' : '' }}>Semua status</option>
                    <option value="success" {{ ($currentStatus ?? '') === 'success' ? 'selected' : '' }}>Success</option>
                    <option value="pending" {{ ($currentStatus ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="expire" {{ ($currentStatus ?? '') === 'expire' ? 'selected' : '' }}>Expire</option>
                    <option value="cancel" {{ ($currentStatus ?? '') === 'cancel' ? 'selected' : '' }}>Cancel</option>
                    <option value="deny" {{ ($currentStatus ?? '') === 'deny' ? 'selected' : '' }}>Deny</option>
                </select>

                <button class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('admin.donations.unpaid') }}" class="btn btn-sm">Reset</a>
            </form>

            {{-- Hapus semua data yang sedang difilter --}}
            <form method="post" action="{{ route('admin.donations.unpaid.deleteAll') }}" class="ml-auto"
                onsubmit="return confirm('Hapus SEMUA data sesuai filter saat ini?')">
                @csrf @method('DELETE')
                <input type="hidden" name="status" value="{{ $currentStatus }}">
                <button class="btn btn-sm btn-error">
                    Hapus Semua{{ $donaturs->total() ? ' (' . $donaturs->total() . ')' : '' }}
                </button>
            </form>
        </div>

        {{-- Tabel + hapus terpilih --}}
        <form method="post" action="{{ route('admin.donations.unpaid.bulk') }}" id="bulkForm">
            @csrf @method('DELETE')

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAll"></th>
                            <th>Tanggal</th>
                            <th>Order ID</th>
                            <th>Nama</th>
                            <th>Campaign</th>
                            <th class="text-right">Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donaturs as $d)
                            <tr>
                                <td>
                                    @if (!$d->statusPay)
                                        <input type="checkbox" class="rowchk" name="ids[]" value="{{ $d->id }}">
                                    @else
                                        <span class="text-xs text-gray-500">-</span>
                                    @endif
                                </td>
                                <td>{{ optional($d->created_at)->format('Y-m-d H:i') }}</td>
                                <td class="font-mono text-xs">{{ $d->order_id }}</td>
                                <td>{{ $d->name }}</td>
                                <td>{{ $d->campaign?->title ?? '-' }}</td>
                                <td class="text-right">Rp {{ number_format((int) $d->nominal, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        if ($d->statusPay) {
                                            $st = 'success';
                                            $cls = 'badge-success';
                                        } else {
                                            $st = $d->payment_status ?? 'pending';
                                            $cls = in_array($st, ['expire', 'cancel', 'deny'])
                                                ? 'badge-error'
                                                : ($st === 'pending'
                                                    ? 'badge-warning'
                                                    : 'badge-ghost');
                                        }
                                    @endphp

                                    <span class="badge {{ $cls }}">{{ $st }}</span>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-gray-400 py-6">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 flex items-center gap-2">
                <button id="btnDeleteSelected" class="btn btn-sm btn-error" disabled
                    onclick="return confirm('Hapus data TERPILIH?')">
                    Hapus Terpilih
                </button>
                <div class="ml-auto">{{ $donaturs->links() }}</div>
            </div>
        </form>
    </div>

    {{-- Mini script: select all + enable/disable tombol --}}
    <script>
        (function() {
            const all = document.getElementById('checkAll');
            const rows = Array.from(document.querySelectorAll('.rowchk'));
            const btn = document.getElementById('btnDeleteSelected');

            function toggleBtn() {
                btn.disabled = !rows.some(c => c.checked);
            }

            if (all) {
                all.addEventListener('change', () => {
                    rows.forEach(c => c.checked = all.checked);
                    toggleBtn();
                });
            }
            rows.forEach(c => c.addEventListener('change', toggleBtn));
        })();
    </script>
@endsection
