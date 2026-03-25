@extends('backend.app')

@section('title', 'Edit Campaign')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">Edit Campaign</h2>

        <div class="overflow-x-auto">
            <form method="post" action="{{ route('campaign.update', $campaign->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Judul</label>
                    <input type="text" name="title" required value="{{ old('title', $campaign->title) }}"
                        class="rounded-lg w-full" />
                </div>

                {{-- Upload Gambar Baru --}}
                <div class="mb-5">
                    <label class="block mb-2 text-sm font-medium">Upload Image Pamflet</label>
                    <input type="file" name="img[]" multiple
                        class="file-input file-input-bordered file-input-secondary w-full" />

                    {{-- Gambar Lama --}}
                    @if ($campaign->images->count())
                        <div class="mt-3">
                            <p class="text-xs text-gray-600 mb-2">Gambar Saat Ini:</p>

                            <div class="grid grid-cols-3 gap-3">
                                @foreach ($campaign->images as $img)
                                    <div class="relative border rounded p-1">
                                        <img src="{{ asset('media/' . $img->image) }}"
                                            class="w-full h-24 object-cover rounded">

                                        <button formaction="{{ route('campaign.image.delete', $img->id) }}"
                                            formmethod="POST" onclick="return confirm('Hapus gambar ini?')"
                                            class="absolute top-1 right-1 bg-red-600 text-white text-xs rounded px-1">
                                            @csrf @method('DELETE') X
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Deskripsi --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Deskripsi</label>
                    <textarea name="description" id="editor" required rows="5" class="rounded-lg w-full">{{ old('description', $campaign->description) }}</textarea>
                </div>

                {{-- Alamat --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Alamat Donasi Langsung</label>
                    <textarea name="address" class="rounded-lg w-full" rows="3">{{ old('address', $campaign->address) }}</textarea>
                </div>

                {{-- Maps --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Link Google Maps</label>
                    <input name="maps_url" type="url" class="rounded-lg w-full"
                        value="{{ old('maps_url', $campaign->maps_url) }}" />
                </div>

                {{-- Harga --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Harga</label>
                    <input name="price" type="number" required class="rounded-lg w-full"
                        value="{{ old('price', $campaign->price) }}" />
                </div>

                {{-- Waktu --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Waktu</label>
                    <input id="timePickerEdit" type="text" name="time" class="rounded-lg w-full"
                        value="{{ old('time', optional($campaign->time)->format('Y-m-d H:i')) }}" />
                </div>

                {{-- Kategori --}}
                <div class="mb-5">
                    <label class="block mb-1 text-sm font-medium">Kategori</label>
                    <select name="category_id" class="rounded-lg w-full" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $campaign->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5 flex justify-center gap-3">
                    <a href="{{ route('campaign') }}" class="btn btn-warning btn-sm">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- CKEditor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#editor'), {
            ckfinder: {
                uploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}"
            }
        });
    </script>

    {{-- Flatpickr --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        flatpickr("#timePickerEdit", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            altInput: true,
            altFormat: "d F Y H:i",
            time_24hr: true,
            locale: "id"
        });
    </script>
@endsection
