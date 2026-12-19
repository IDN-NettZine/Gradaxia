@extends('layouts.admin')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-[#087F83]">
                Admin Center
            </span>

            <h1 class="mt-2 text-3xl font-extrabold text-[#182B30]">
                Moderasi Produk
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Periksa dan kelola listing yang dibuat oleh mahasiswa Gradexia.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-6 flex flex-wrap gap-2">
            @foreach ([
                    '' => 'Semua',
                    'pending' => 'Menunggu',
                    'published' => 'Dipublikasikan',
                    'rejected' => 'Ditolak',
                ] as $value => $label)
                <a href="{{ route('admin.products.index', ['status' => $value]) }}" class="rounded-xl border px-4 py-2 text-sm font-semibold transition
                                               {{ request('status', '') === $value
                ? 'border-[#087F83] bg-[#E8F8F6] text-[#087F83]'
                : 'border-[#E7ECEC] bg-white text-gray-600 hover:bg-gray-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#E7ECEC] bg-white">

            @if ($products->isEmpty())
                <div class="px-6 py-16 text-center">
                    <div class="text-4xl">📋</div>

                    <h3 class="mt-4 font-bold text-[#182B30]">
                        Tidak Ada Produk
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Belum ada listing pada kategori status ini.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#F8FAFA] text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-6 py-4">Produk</th>
                                <th class="px-6 py-4">Penjual</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E7ECEC]">
                            @foreach ($products as $product)
                                <tr class="hover:bg-[#F8FAFA]">

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($product->images->isNotEmpty())
                                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                                    alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover">
                                            @else
                                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F8F6]">
                                                    📦
                                                </div>
                                            @endif

                                            <div>
                                                <p class="font-semibold text-[#182B30]">
                                                    {{ $product->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-400">
                                                    {{ ucfirst($product->type) }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $product->store->store_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $product->category->name }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-[#182B30]">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $classes = [
                                                'pending' => 'bg-amber-50 text-amber-700',
                                                'published' => 'bg-green-50 text-green-700',
                                                'rejected' => 'bg-red-50 text-red-700',
                                            ];
                                        @endphp

                                        <span
                                            class="rounded-full px-3 py-1.5 text-xs font-bold {{ $classes[$product->status] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($product->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                            class="whitespace-nowrap font-semibold text-[#087F83] hover:text-[#06696D]">
                                            Periksa →
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-[#E7ECEC] px-6 py-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection