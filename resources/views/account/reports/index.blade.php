@extends('layouts.student')

@section('content')
    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700',
            'reviewed' => 'bg-blue-50 text-blue-700',
            'resolved' => 'bg-green-50 text-green-700',
            'rejected' => 'bg-red-50 text-red-700',
        ];

        $statusLabels = [
            'pending' => 'Menunggu Pemeriksaan',
            'reviewed' => 'Sedang Ditinjau',
            'resolved' => 'Selesai',
            'rejected' => 'Ditolak',
        ];

        $reasonLabels = [
            'spam' => 'Spam',
            'harassment' => 'Pelecehan',
            'fraud' => 'Penipuan',
            'irrelevant' => 'Tidak Relevan',
            'inappropriate' => 'Konten Tidak Pantas',
            'other' => 'Lainnya',
        ];
    @endphp

    <div class="min-h-screen bg-[#F8FAFA] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-6xl">

            <div class="mb-8">
                <a href="{{ route('account.dashboard') }}" class="text-sm font-medium text-[#087F83] hover:underline">
                    ← Kembali ke Dashboard
                </a>

                <h1 class="mt-4 text-2xl font-bold text-[#182B30]">
                    Riwayat Laporan
                </h1>

                <p class="mt-2 text-sm text-[#6B7D82]">
                    Pantau laporan ulasan yang pernah kamu kirimkan.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-[#E7ECEC] bg-white shadow-sm">

                @forelse ($reports as $report)
                    @php
                        $isProductReview = $report->reportable_type === \App\Models\ProductReview::class;
                        $isStoreReview = $report->reportable_type === \App\Models\StoreReview::class;

                        $reportType = match (true) {
                            $isProductReview => 'Ulasan Produk',
                            $isStoreReview => 'Ulasan Toko',
                            default => 'Jenis Ulasan Tidak Dikenal',
                        };
                    @endphp

                    <div class="border-b border-[#E7ECEC] p-5 last:border-b-0 sm:p-6">

                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">

                            <div class="min-w-0 flex-1">

                                <div class="mb-3 flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-[#E8F8F6] px-3 py-1 text-xs font-semibold text-[#087F83]">
                                        {{ $reportType }}
                                    </span>

                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$report->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$report->status] ?? ucfirst(str_replace('_', ' ', $report->status)) }}
                                    </span>
                                </div>

                                <h2 class="font-semibold text-[#182B30]">
                                    {{ $reasonLabels[$report->reason] ?? ucfirst(str_replace('_', ' ', $report->reason)) }}
                                </h2>

                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#6B7D82]">
                                    {{ $report->description ?: 'Tidak ada keterangan tambahan.' }}
                                </p>

                                <p class="mt-3 text-xs text-[#89999C]">
                                    Dikirim pada
                                    {{ $report->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </p>

                                @if ($report->admin_notes)
                                    <div class="mt-4 rounded-xl border border-[#E7ECEC] bg-[#F8FAFA] p-4">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="flex h-6 w-6 items-center justify-center rounded-full bg-[#E8F8F6] text-xs font-bold text-[#087F83]">
                                                i
                                            </span>

                                            <p class="text-xs font-semibold text-[#087F83]">
                                                Catatan Admin
                                            </p>
                                        </div>

                                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#182B30]">
                                            {{ $report->admin_notes }}
                                        </p>
                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>

                @empty
                    <div class="px-6 py-16 text-center">
                        <div
                            class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E8F8F6] text-2xl font-bold text-[#087F83]">
                            !
                        </div>

                        <h2 class="mt-4 font-semibold text-[#182B30]">
                            Belum Ada Laporan
                        </h2>

                        <p class="mt-2 text-sm text-[#6B7D82]">
                            Laporan yang kamu kirimkan akan muncul di halaman ini.
                        </p>

                        <a href="{{ route('marketplace.index') }}"
                            class="mt-5 inline-flex rounded-xl bg-[#087F83] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#06696D]">
                            Jelajahi Marketplace
                        </a>
                    </div>
                @endforelse

            </div>

            @if ($reports->hasPages())
                <div class="mt-6">
                    {{ $reports->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection