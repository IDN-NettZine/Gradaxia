@extends('layouts.student')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6">

        <a href="{{ route('account.products.index') }}" class="text-sm font-medium text-gray-500 hover:text-[#087F83]">
            ← Kembali ke Produk Saya
        </a>

        <div class="mt-6">
            <span class="text-xs font-bold uppercase tracking-wider text-[#087F83]">
                Seller Center
            </span>
            <h1 class="mt-2 text-3xl font-extrabold text-[#182B30]">
                Tambah Listing
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Lengkapi informasi listing yang ingin kamu tawarkan di Gradexia.
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Ada data yang perlu diperbaiki:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('account.products.store') }}" method="POST" enctype="multipart/form-data"
            class="mt-8 space-y-6">

            @csrf

            {{-- Jenis listing --}}
            <section class="rounded-2xl border border-[#E7ECEC] bg-white p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#182B30]">Jenis Listing</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pilih jenis penawaran yang ingin kamu buat.
                </p>

                <div class="mt-5 grid gap-3 sm:grid-cols-3">

                    @foreach ([
            'goods' => ['📦', 'Barang', 'Jual barang fisik'],
            'service' => ['🛠️', 'Jasa', 'Tawarkan layanan'],
            'bundle' => ['🎁', 'Bundle', 'Paket beberapa barang'],
        ] as $value => $option)
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="{{ $value }}" class="peer sr-only"
                                {{ old('type', 'goods') === $value ? 'checked' : '' }} required>

                            <div
                                class="h-full rounded-xl border border-[#E7ECEC] p-4 transition peer-checked:border-[#087F83] peer-checked:bg-[#E8F8F6]">
                                <div class="text-2xl">{{ $option[0] }}</div>
                                <p class="mt-3 font-bold text-[#182B30]">{{ $option[1] }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $option[2] }}</p>
                            </div>
                        </label>
                    @endforeach

                </div>
            </section>

            {{-- Informasi utama --}}
            <section class="rounded-2xl border border-[#E7ECEC] bg-white p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#182B30]">Informasi Listing</h2>

                <div class="mt-6 space-y-5">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Nama Listing
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="255"
                            placeholder="Contoh: Mouse Logitech G102"
                            class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm outline-none focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/10">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Kategori
                        </label>
                        <select name="category_id" required
                            class="w-full rounded-xl border border-[#E7ECEC] bg-white px-4 py-3 text-sm outline-none focus:border-[#08BDB5]">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="5" maxlength="5000"
                            placeholder="Jelaskan kondisi, spesifikasi, atau detail listing..."
                            class="w-full resize-y rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm outline-none focus:border-[#08BDB5]">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Harga (Rp)
                        </label>
                        <input type="number" name="price" min="0" max="9999999999.99" step="0.01"
                            value="{{ old('price') }}" required placeholder="Contoh: 150000"
                            class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm outline-none focus:border-[#08BDB5]">
                    </div>

                    {{-- Barang --}}
                    <div id="goods-fields" class="space-y-5 rounded-xl bg-[#F8FAFA] p-5">
                        <h3 class="font-bold text-[#182B30]">Detail Barang</h3>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#182B30]">
                                Stok
                            </label>
                            <input type="number" name="stock" min="0" value="{{ old('stock') }}"
                                placeholder="Jumlah barang tersedia"
                                class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm outline-none focus:border-[#08BDB5]">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#182B30]">
                                Kondisi Barang
                            </label>
                            <select name="condition"
                                class="w-full rounded-xl border border-[#E7ECEC] bg-white px-4 py-3 text-sm outline-none focus:border-[#08BDB5]">
                                <option value="">Pilih kondisi</option>
                                <option value="new" {{ old('condition') === 'new' ? 'selected' : '' }}>Baru</option>
                                <option value="used" {{ old('condition') === 'used' ? 'selected' : '' }}>Bekas</option>
                            </select>
                        </div>
                    </div>

                    {{-- Bundle --}}
                    <div id="bundle-fields" class="hidden space-y-5 rounded-xl bg-[#E8F8F6] p-5">
                        <div>
                            <h3 class="font-bold text-[#087F83]">Komponen Bundle</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                Pilih barang dari tokomu yang akan dimasukkan ke paket.
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#182B30]">
                                Target Program Studi
                            </label>

                            <select name="target_study_program_id"
                                class="w-full rounded-xl border border-[#E7ECEC] bg-white px-4 py-3 text-sm outline-none focus:border-[#08BDB5]">
                                <option value="">Semua Program Studi</option>
                                @foreach ($studyPrograms as $program)
                                    <option value="{{ $program->id }}"
                                        {{ old('target_study_program_id') == $program->id ? 'selected' : '' }}>
                                        {{ $program->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="bundle-items" class="space-y-3">
                            @php
                                $oldBundleItems = old('bundle_items', [['product_id' => '', 'quantity' => 1]]);
                            @endphp

                            @foreach ($oldBundleItems as $index => $oldItem)
                                <div
                                    class="bundle-item grid grid-cols-1 gap-3 rounded-xl border border-[#D6EFEC] bg-white p-4 sm:grid-cols-[1fr_110px_auto]">
                                    <div>
                                        <label class="mb-2 block text-xs font-semibold text-gray-600">
                                            Barang
                                        </label>
                                        <select name="bundle_items[{{ $index }}][product_id]"
                                            class="w-full rounded-lg border border-[#E7ECEC] bg-white px-3 py-2.5 text-sm">
                                            <option value="">Pilih barang</option>
                                            @foreach ($components as $component)
                                                <option value="{{ $component->id }}"
                                                    {{ ($oldItem['product_id'] ?? '') == $component->id ? 'selected' : '' }}>
                                                    {{ $component->name }} —
                                                    Rp{{ number_format($component->price, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-xs font-semibold text-gray-600">
                                            Jumlah
                                        </label>
                                        <input type="number" name="bundle_items[{{ $index }}][quantity]"
                                            min="1" max="999" value="{{ $oldItem['quantity'] ?? 1 }}"
                                            class="w-full rounded-lg border border-[#E7ECEC] px-3 py-2.5 text-sm">
                                    </div>

                                    <div class="flex items-end">
                                        <button type="button"
                                            class="remove-bundle-item rounded-lg border border-red-200 px-3 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" id="add-bundle-item"
                            class="rounded-lg border border-[#087F83] px-4 py-2.5 text-sm font-bold text-[#087F83] hover:bg-white">
                            + Tambah Komponen
                        </button>

                        @if ($components->isEmpty())
                            <p class="rounded-lg bg-amber-50 p-3 text-sm text-amber-700">
                                Kamu belum memiliki barang yang dipublikasikan dan memiliki stok. Publikasikan barang
                                terlebih dahulu sebelum membuat bundle.
                            </p>
                        @endif
                    </div>

                    {{-- Jasa --}}
                    <div id="service-fields" class="hidden rounded-xl bg-[#F8FAFA] p-5">
                        <h3 class="font-bold text-[#182B30]">Informasi Jasa</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Jelaskan layanan yang kamu tawarkan secara lengkap pada bagian deskripsi.
                        </p>
                    </div>

                </div>
            </section>

            {{-- Foto --}}
            <section class="rounded-2xl border border-[#E7ECEC] bg-white p-6 sm:p-8">
                <h2 class="text-lg font-bold text-[#182B30]">Foto Listing</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Unggah 1 sampai 5 foto. Format JPG, PNG, atau WEBP. Maksimal 2 MB per foto.
                </p>

                <input type="file" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple required
                    class="mt-5 block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#E8F8F6] file:px-4 file:py-2.5 file:font-semibold file:text-[#087F83] hover:file:bg-[#d9f2ef]">
            </section>

            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <a href="{{ route('account.products.index') }}"
                    class="rounded-xl border border-[#E7ECEC] px-6 py-3 text-center text-sm font-bold text-gray-600 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#087F83] px-7 py-3 text-sm font-bold text-white hover:bg-[#06696D]">
                    Kirim untuk Moderasi →
                </button>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeInputs = document.querySelectorAll('input[name="type"]');

            const goodsFields = document.getElementById('goods-fields');
            const bundleFields = document.getElementById('bundle-fields');
            const serviceFields = document.getElementById('service-fields');

            const stockInput = document.querySelector('input[name="stock"]');
            const conditionInput = document.querySelector('select[name="condition"]');

            const bundleItems = document.getElementById('bundle-items');
            const addButton = document.getElementById('add-bundle-item');

            let itemIndex = {{ count($oldBundleItems) }};

            function updateFields() {
                const selected = document.querySelector('input[name="type"]:checked')?.value;

                goodsFields.classList.toggle('hidden', selected !== 'goods');
                bundleFields.classList.toggle('hidden', selected !== 'bundle');
                serviceFields.classList.toggle('hidden', selected !== 'service');

                stockInput.required = selected === 'goods';
                conditionInput.required = selected === 'goods';

                stockInput.disabled = selected !== 'goods';
                conditionInput.disabled = selected !== 'goods';

                document.querySelectorAll('#bundle-fields select, #bundle-fields input')
                    .forEach(input => {
                        input.disabled = selected !== 'bundle';
                    });
            }

            typeInputs.forEach(input => {
                input.addEventListener('change', updateFields);
            });

            addButton.addEventListener('click', function() {
                const wrapper = document.createElement('div');

                wrapper.className =
                    'bundle-item grid grid-cols-1 gap-3 rounded-xl border border-[#D6EFEC] bg-white p-4 sm:grid-cols-[1fr_110px_auto]';

                wrapper.innerHTML = `
            <div>
                <label class="mb-2 block text-xs font-semibold text-gray-600">Barang</label>
                <select name="bundle_items[${itemIndex}][product_id]" required
                    class="w-full rounded-lg border border-[#E7ECEC] bg-white px-3 py-2.5 text-sm">
                    <option value="">Pilih barang</option>
                    @foreach ($components as $component)
                        <option value="{{ $component->id }}">
                            {{ $component->name }} — Rp{{ number_format($component->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold text-gray-600">Jumlah</label>
                <input type="number" name="bundle_items[${itemIndex}][quantity]"
                    min="1" max="999" value="1" required
                    class="w-full rounded-lg border border-[#E7ECEC] px-3 py-2.5 text-sm">
            </div>

            <div class="flex items-end">
                <button type="button"
                    class="remove-bundle-item rounded-lg border border-red-200 px-3 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                    Hapus
                </button>
            </div>
        `;

                bundleItems.appendChild(wrapper);
                itemIndex++;
            });

            bundleItems.addEventListener('click', function(event) {
                if (event.target.classList.contains('remove-bundle-item')) {
                    const items = bundleItems.querySelectorAll('.bundle-item');

                    if (items.length > 1) {
                        event.target.closest('.bundle-item').remove();
                    }
                }
            });

            updateFields();
        });
    </script>
@endsection
