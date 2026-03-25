@section('title')
    {{ 'Payout' }}
@endsection
@extends('backend.app')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Admin Payout per Campaign
        </h2>

        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Terkumpul</th>
                        <th>Saldo Bersih (95%)</th>
                        <th>Sisa Bisa Dicairkan</th>
                        <th>Owner</th>
                        <th>Payout</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campaigns as $c)
                        <tr>
                            <td class="align-top">
                                <div class="font-semibold">{{ $c->title }}</div>
                                <div class="text-xs text-gray-500">ID: {{ $c->id }}</div>
                            </td>
                            <td class="align-top">Rp {{ number_format($c->collected, 0, ',', '.') }}</td>
                            <td class="align-top">Rp {{ number_format($c->saldoBersih, 0, ',', '.') }}</td>
                            <td class="align-top">
                                @if ($c->sisa > 0)
                                    <span class="badge badge-success">Rp {{ number_format($c->sisa, 0, ',', '.') }}</span>
                                @else
                                    <span class="badge badge-ghost">Rp 0</span>
                                @endif
                            </td>
                            <td class="align-top">
                                <div>{{ $c->owner }}</div>
                                <div class="text-xs text-gray-500">{{ $c->owner_email }}</div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('d.payout.store') }}" class="space-y-2">
                                    @csrf
                                    <input type="hidden" name="campaign_id" value="{{ $c->id }}" />

                                    <div class="flex gap-2">
                                        <input name="nominal" type="number" min="1000" step="1000"
                                            placeholder="Nominal" class="input input-bordered input-sm w-32"
                                            value="{{ $c->sisa > 0 ? $c->sisa : '' }}"
                                            @if ($c->sisa <= 0) disabled @endif />
                                        <input name="ewallet" type="text" class="input input-bordered input-sm w-28"
                                            placeholder="E-Wallet" value="{{ $c->ewallet }}"
                                            @if ($c->sisa <= 0) disabled @endif />
                                        <input name="nohp" type="text" class="input input-bordered input-sm w-40"
                                            placeholder="No. HP Tujuan" value="{{ $c->nohp }}"
                                            @if ($c->sisa <= 0) disabled @endif />
                                    </div>

                                    <label class="label cursor-pointer gap-2">
                                        <input type="checkbox" name="mark_success" value="1"
                                            class="checkbox checkbox-sm" />
                                        <span class="label-text text-sm">Tandai sukses (saya sudah transfer)</span>
                                    </label>

                                    <div>
                                        <button class="btn btn-primary btn-sm"
                                            @if ($c->sisa <= 0) disabled @endif
                                            onclick="return confirm('Lanjutkan payout campaign ini?')">
                                            <span class="inline-flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <rect x="3" y="7" width="18" height="10" rx="2"
                                                        ry="2"></rect>
                                                    <circle cx="12" cy="12" r="2.5"></circle>
                                                    <path d="M7 9h0M17 15h0"></path>
                                                </svg>
                                                Payout
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500">Belum ada campaign.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
