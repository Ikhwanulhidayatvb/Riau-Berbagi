@extends('backend.app')

@section('title', 'Tambah Campaign')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Tambah Campaign
        </h2>

        <div class="overflow-x-auto">
            <form method="post" action="/campaign/store" enctype="multipart/form-data">
                @csrf

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Judul</label>
                    <input name="title" required type="text" value="{{ old('title') }}" placeholder="Judul Donasi"
                        class="rounded-lg w-full" />
                </div>

                <div class="mb-5">
                    <label class="block mb-2 text-sm font-medium">Upload Image Pamflet</label>
                    <input type="file" name="img[]" multiple required
                        class="file-input file-input-bordered file-input-secondary w-full" />
                </div>

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Deskripsi</label>
                    <textarea name="description" id="editor" rows="5" class="rounded-lg w-full"
                        placeholder="Deskripsikan tentang apa donasi ini">{{ old('description') }}</textarea>
                </div>

                {{-- Alamat --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Alamat Donasi Langsung (opsional)</label>
                    <textarea name="address" rows="3" class="rounded-lg w-full" placeholder="alamat">{{ old('address') }}</textarea>
                </div>

                {{-- Google Maps --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Link Google Maps (opsional)</label>
                    <input name="maps_url" type="url" class="rounded-lg w-full" value="{{ old('maps_url') }}"
                        placeholder="https://maps.google.com/?q=..." />
                </div>

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Harga</label>
                    <input type="number" name="price" required value="{{ old('price') }}"
                        placeholder="Nominal Target Donasi" class="rounded-lg w-full" />
                </div>

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Waktu</label>
                    <input id="timePicker" type="text" name="time" class="rounded-lg w-full"
                        value="{{ old('time') }}" placeholder="Tanggal Berakhir Donasi" />
                </div>

                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Kategori</label>
                    <select name="category_id" required class="rounded-lg w-full">
                        <option disabled selected>== Pilih Kategori ==</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-5 flex justify-center gap-3 relative z-10">
                    <a href="{{ route('campaign') }}" class="btn btn-warning btn-sm">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- Flatpickr --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

    <script>
        flatpickr("#timePicker", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            altInput: true,
            altFormat: "d F Y H:i",
            time_24hr: true,
            minDate: "today",
            locale: "id"
        });
    </script>

    {{-- CKEditor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#editor'), {
            ckfinder: {
                uploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}"
            }
        }).catch(console.error);
    </script>
@endsection
