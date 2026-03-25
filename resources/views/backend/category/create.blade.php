@extends('backend.app')
@section('title', 'Category Campaign')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Category Campaign
        </h2>

        {{-- Flash --}}
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        {{-- Error summary (optional) --}}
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
            <form method="POST" action="{{ route('category.store') }}" enctype="multipart/form-data" class="max-w-xl">
                @csrf

                <div class="mb-5">
                    <label for="title" class="block mb-1 text-sm font-medium text-gray-900">Judul</label>
                    <input id="title" name="title" type="text" required value="{{ old('title') }}"
                        class="rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full @error('title') border-red-500 @enderror"
                        placeholder="Mis. Sosial, Kebakaran, Panti Asuhan" />
                    @error('title')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="file" class="block mb-2 text-sm font-medium text-gray-900">Upload Icon Category</label>
                    <input id="file" name="file" type="file" required
                        accept=".jpg,.jpeg,.png,.webp,.svg,image/svg+xml"
                        class="block file-input file-input-bordered file-input-secondary w-full @error('file') border-red-500 @enderror" />
                    <p class="text-xs text-gray-500 mt-1">Disarankan ukuran kecil (≤ 200 KB). Format: JPG/PNG/WebP/SVG.</p>
                    @error('file')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    {{-- Preview gambar --}}
                    <img id="preview" class="mt-3 hidden max-h-40 rounded border" alt="Preview icon" />
                </div>

                <div class="mb-5 flex justify-center gap-3">
                    <a href="{{ route('category') }}" class="btn btn-warning btn-sm">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Preview + guard ukuran (opsional)
        const input = document.getElementById('file');
        const prev = document.getElementById('preview');
        input?.addEventListener('change', (e) => {
            const f = e.target.files?.[0];
            if (!f) {
                prev.src = '';
                prev.classList.add('hidden');
                return;
            }
            // batas ~ 1MB (ubah sesuai kebutuhan)
            const MAX = 1024 * 1024;
            if (f.size > MAX) {
                alert('Ukuran file terlalu besar. Maksimal 1MB.');
                e.target.value = '';
                prev.src = '';
                prev.classList.add('hidden');
                return;
            }
            prev.src = URL.createObjectURL(f);
            prev.classList.remove('hidden');
        });
    </script>
@endsection
