@extends('backend.app')
@section('title', 'Edit Category')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Edit Category
        </h2>

        {{-- Flash --}}
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error mb-4">{{ session('error') }}</div>
        @endif

        {{-- Errors --}}
        @if ($errors->any())
            <div class="alert alert-error mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto">
            <form method="POST" action="{{ route('category.update', $category->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div class="mb-5">
                    <label for="title" class="block mb-1 text-sm font-medium text-gray-900 dark:text-gray-100">
                        Judul
                    </label>
                    <input id="title" name="title" type="text" required
                        value="{{ old('title', $category->title) }}"
                        class="rounded-lg block w-full focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                        placeholder="Nama kategori (mis. Sosial, Kebakaran, Panti Asuhan)">
                    @error('title')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon saat ini --}}
                <div class="mb-3">
                    <label class="block mb-1 text-sm font-medium text-gray-900 dark:text-gray-100">
                        Icon saat ini
                    </label>
                    @php
                        $icon = $category->file;
                        $isFull = \Illuminate\Support\Str::startsWith($icon, ['http://', 'https://']);
                        $iconUrl = $icon ? ($isFull ? $icon : asset('img/' . $icon)) : null;
                    @endphp

                    @if ($iconUrl)
                        <img src="{{ $iconUrl }}" alt="Icon {{ $category->title }}"
                            class="w-24 h-24 object-cover rounded border">
                    @else
                        <div
                            class="w-24 h-24 rounded bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-xs text-gray-500">
                            Tidak ada icon
                        </div>
                    @endif
                </div>

                {{-- Upload icon baru (opsional) --}}
                <div class="mb-6">
                    <label for="file" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                        Upload Icon Category (opsional)
                    </label>
                    <input id="file" name="file" type="file" accept=".png,.jpg,.jpeg,.webp,.svg,image/svg+xml"
                        class="block file-input file-input-bordered file-input-secondary w-full @error('file') border-red-500 @enderror">
                    @error('file')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                    {{-- Preview ikon baru --}}
                    <img id="preview" class="mt-3 hidden max-h-40 rounded border" alt="Preview icon baru" />
                    <p class="text-xs text-gray-500 mt-1">
                        Biarkan kosong jika tidak ingin mengubah icon. Format: PNG/JPG/WebP/SVG. Disarankan ukuran kecil.
                    </p>
                </div>

                <div class="mb-5 flex justify-center gap-3">
                    <a href="{{ route('category') }}" class="btn btn-warning btn-sm">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Preview JS --}}
    <script>
        document.getElementById('file')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            const prev = document.getElementById('preview');
            if (file) {
                prev.src = URL.createObjectURL(file);
                prev.classList.remove('hidden');
            } else {
                prev.src = '';
                prev.classList.add('hidden');
            }
        });
    </script>
@endsection
