
@extends('layouts.student')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-sm font-semibold text-[#087F83]">SELLER CENTER</p>
            <h1 class="text-3xl font-bold text-[#182B30] mt-1">Produk Saya</h1>
            <p class="text-sm text-gray-500 mt-2">
                Kelola produk, harga, dan persediaan tokomu.
            </p>
        </div>

        <a href="{{ route('account.products.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#087F83] text-white font-semibold hover:bg-[#06696D] transition">
            + Tambah Produk
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Jenis</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($products as $product)
                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($product->images->isNotEmpty())
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                             class="w-12 h-12 rounded-lg object-cover"
                                             alt="{{ $product->name }}">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-gray-100"></div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $product->name }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            {{ $product->slug }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @switch($product->type)
                                    @case('goods')
                                        Barang
                                        @break
                                    @case('service')
                                        Jasa
                                        @break
                                    @case('bundle')
                                        Bundle
                                        @break
                                @endswitch
                            </td>

                            <td class="px-6 py-4 font-medium">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($product->type === 'goods')
                                    <span class="font-semibold {{ $product->stock <= 0 ? 'text-red-600' : 'text-gray-800' }}">
                                        {{ $product->stock ?? 0 }}
                                    </span>
                                    <span class="text-gray-400 text-xs">unit</span>
                                @elseif ($product->type === 'bundle')
                                    <span class="text-purple-700 font-medium">
                                        Stok otomatis
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = [
                                        'draft' => 'bg-gray-100 text-gray-700',
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'published' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                        'archived' => 'bg-gray-200 text-gray-600',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$product->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($product->status) }}
                                </span>

                                @if ($product->status === 'rejected' && $product->rejection_reason)
                                    <p class="text-xs text-red-600 mt-2 max-w-40">
                                        {{ $product->rejection_reason }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-col items-start gap-2">

                                    @if ($product->type === 'goods' && $product->status !== 'archived')
                                        <button
                                            type="button"
                                            onclick="openStockModal({{ $product->id }}, @js($product->name), {{ $product->stock ?? 0 }})"
                                            class="text-[#087F83] font-semibold hover:underline">
                                            Atur Stok
                                        </button>
                                    @endif

                                    <a href="{{ route('account.products.edit', $product) }}"
                                       class="text-blue-600 font-medium hover:underline">
                                        Edit
                                    </a>

                                    @if ($product->status !== 'archived')
                                        <form action="{{ route('account.products.archive', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Arsipkan produk ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="text-red-600 font-medium hover:underline">
                                                Arsipkan
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                Belum ada produk di tokomu.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>

    </div>
</div>

<!-- Modal Atur Stok -->
<div id="stockModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">

        <div class="flex justify-between items-start mb-5">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Atur Stok</h2>
                <p id="stockProductName" class="text-sm text-gray-500 mt-1"></p>
            </div>

            <button type="button"
                    onclick="closeStockModal()"
                    class="text-gray-400 hover:text-gray-700 text-xl">
                &times;
            </button>
        </div>

        <div class="bg-[#E8F8F6] rounded-xl p-4 mb-5">
            <p class="text-xs text-gray-500">Stok saat ini</p>
            <p class="text-2xl font-bold text-[#087F83]">
                <span id="currentStock">0</span> unit
            </p>
        </div>

        <form id="stockForm" method="POST">
            @csrf
            @method('PATCH')

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Jenis Penyesuaian
            </label>

            <select name="direction"
                    id="stockDirection"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 mb-4 focus:ring-2 focus:ring-[#08BDB5] focus:outline-none">
                <option value="add">Tambah Stok (+)</option>
                <option value="remove">Kurangi Stok (-)</option>
            </select>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Jumlah
            </label>

            <input type="number"
                   name="quantity"
                   min="1"
                   max="999999"
                   required
                   placeholder="Masukkan jumlah stok"
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 mb-4 focus:ring-2 focus:ring-[#08BDB5] focus:outline-none">

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Catatan (opsional)
            </label>

            <textarea name="note"
                      rows="3"
                      maxlength="500"
                      placeholder="Contoh: Restock barang dari supplier"
                      class="w-full border border-gray-300 rounded-xl px-4 py-3 mb-5 focus:ring-2 focus:ring-[#08BDB5] focus:outline-none"></textarea>

            <div class="flex gap-3">
                <button type="button"
                        onclick="closeStockModal()"
                        class="flex-1 px-4 py-3 rounded-xl border border-gray-300 font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </button>

                <button type="submit"
                        class="flex-1 px-4 py-3 rounded-xl bg-[#087F83] text-white font-semibold hover:bg-[#06696D]">
                    Simpan Stok
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openStockModal(productId, productName, stock) {
        const modal = document.getElementById('stockModal');
        const form = document.getElementById('stockForm');

        form.action = `/account/products/${productId}/stock`;

        document.getElementById('stockProductName').textContent = productName;
        document.getElementById('currentStock').textContent = stock;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeStockModal() {
        const modal = document.getElementById('stockModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('stockModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeStockModal();
        }
    });
</script>
@endsection
