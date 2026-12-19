@extends('layouts.student')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <div>
            <a href="{{ route('account.products.index') }}" class="text-sm text-gray-500 hover:text-teal-600">
                ← Kembali ke Produk Saya
            </a>

            <h1 class="text-2xl font-bold text-gray-900 mt-3">
                Edit Produk
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi produk Gradexia.
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <p class="font-semibold mb-2">Ada kesalahan:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('account.products.update', $product) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">

            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-5">

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Tipe Produk
                    </label>

                    <input type="text" value="{{ ucfirst($product->type) }}" disabled
                        class="w-full rounded-xl border-gray-200 bg-gray-100 text-gray-500">

                    <p class="text-xs text-gray-500 mt-2">
                        Tipe produk tidak dapat diubah setelah listing dibuat.
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Nama Produk
                    </label>

                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500">

                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Kategori
                    </label>

                    <select name="category_id" required
                        class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500">

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Deskripsi
                    </label>

                    <textarea name="description" rows="5"
                        class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Harga (Rp)
                    </label>

                    <input type="number" name="price" min="0" step="100" value="{{ old('price', $product->price) }}"
                        required class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                </div>

                @if ($product->type === 'bundle')
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Target Program Studi
                        </label>

                        <select name="target_study_program_id"
                            class="w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500">

                            <option value="">Semua Program Studi</option>

                            @foreach ($studyPrograms as $program)
                                <option value="{{ $program->id }}" @selected(old('target_study_program_id', $product->target_study_program_id) == $program->id)>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-sm font-semibold">
                            Komponen Bundle
                        </label>

                        <div id="bundle-items" class="space-y-3">
                            @php
                                $oldItems = old(
                                    'bundle_items',
                                    $product->bundleItems
                                        ->map(
                                            fn($item) => [
                                                'product_id' => $item->component_product_id,
                                                'quantity' => $item->quantity,
                                            ],
                                        )
                                        ->toArray(),
                                );
                            @endphp

                            @foreach ($oldItems as $index => $item)
                                <div class="bundle-row grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <select name="bundle_items[{{ $index }}][product_id]" required
                                        class="rounded-xl border-gray-300">
                                        <option value="">Pilih barang</option>

                                        @foreach ($components as $component)
                                            <option value="{{ $component->id }}" @selected(($item['product_id'] ?? '') == $component->id)>
                                                {{ $component->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="flex gap-2">
                                        <input type="number" name="bundle_items[{{ $index }}][quantity]" min="1" max="999"
                                            value="{{ $item['quantity'] ?? 1 }}" required class="w-full rounded-xl border-gray-300">

                                        <button type="button" onclick="this.closest('.bundle-row').remove()"
                                            class="px-4 rounded-xl bg-red-50 text-red-600">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="add-component"
                            class="text-sm font-semibold text-teal-700 hover:text-teal-900">
                            + Tambah Komponen
                        </button>
                    </div>
                @endif

                <div class="space-y-3">
                    <label class="block text-sm font-semibold">
                        Gambar Produk Saat Ini
                    </label>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach ($product->images as $image)
                            <div class="rounded-xl overflow-hidden border border-gray-200">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}"
                                    class="w-full h-32 object-cover">
                            </div>
                        @endforeach
                    </div>

                    <label class="block text-sm font-semibold pt-3">
                        Tambah Gambar
                    </label>

                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                        class="w-full text-sm">

                    <p class="text-xs text-gray-500">
                        Maksimal 5 gambar secara keseluruhan. Gambar lama tetap tersimpan.
                        Format JPG, PNG, atau WEBP, maksimal 2 MB per gambar.
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('account.products.index') }}"
                    class="px-5 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold">
                    Batal
                </a>

                <button type="submit" class="px-5 py-3 rounded-xl bg-teal-600 text-white font-semibold hover:bg-teal-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    @if ($product->type === 'bundle')
        <script>
            const container = document.getElementById('bundle-items');
            const addButton = document.getElementById('add-component');

            let itemIndex = {{ count($oldItems) }};

            addButton.addEventListener('click', function () {
                const row = document.createElement('div');

                row.className = 'bundle-row grid grid-cols-1 md:grid-cols-2 gap-3';

                row.innerHTML = `
                                    <select name="bundle_items[${itemIndex}][product_id]"
                                            required
                                            class="rounded-xl border-gray-300">
                                        <option value="">Pilih barang</option>

                                        @foreach ($components as $component)
                                            <option value="{{ $component->id }}">
                                                {{ $component->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="flex gap-2">
                                        <input type="number"
                                               name="bundle_items[${itemIndex}][quantity]"
                                               min="1"
                                               max="999"
                                               value="1"
                                               required
                                               class="w-full rounded-xl border-gray-300">

                                        <button type="button"
                                                class="px-4 rounded-xl bg-red-50 text-red-600"
                                                onclick="this.closest('.bundle-row').remove()">
                                            Hapus
                                        </button>
                                    </div>
                                `;

                container.appendChild(row);
                itemIndex++;
            });
        </script>
    @endif
@endsection