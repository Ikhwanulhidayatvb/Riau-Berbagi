@section('title')
    {{ 'Withdraw' }}
@endsection
@extends('backend.app')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Update Withdraw
        </h2>

        <div class="overflow-x-auto">
            <form method="post" action="{{ route('d.withdraw.update', ['id' => $withdraw->id]) }}"class="mb-4">
                @csrf
                @method('PUT')

                <input type="hidden" name="status" value="1">
                <button class="btn btn-success btn-sm" onclick="return confirm('Setujui & tandai sudah cair?')">
                    Setujui Sekarang
                </button>
                
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Nama</label>
                    <input name="name" type="text" value="{{ $withdraw->name }}" readonly
                        class="block w-full form-input p-3 rounded-lg" />
                </div>

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Nominal</label>
                    <input name="nominal" type="text"
                        value="Rp {{ number_format((int) $withdraw->nominal, 0, ',', '.') }}" readonly
                        class="block w-full form-input p-3 rounded-lg" />
                </div>

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">E-Wallet</label>
                    <input name="ewallet" type="text" value="{{ $withdraw->ewallet }}" readonly
                        class="block w-full form-input p-3 rounded-lg" />
                </div>

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">No. HP</label>
                    <input name="nohp" type="text" value="{{ $withdraw->nohp }}" readonly
                        class="block w-full form-input p-3 rounded-lg" />
                </div>

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Status Update</label>
                    <select name="status" class="block w-full form-input p-3 rounded-lg">
                        <option value="0" {{ (int) $withdraw->status === 0 ? 'selected' : '' }}>Pending</option>
                        <option value="1" {{ (int) $withdraw->status === 1 ? 'selected' : '' }}>Success</option>
                    </select>
                    @error('status')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5 flex justify-center gap-3">
                    <a href="{{ route('d.withdraw') }}" class="btn btn-warning btn-sm">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
