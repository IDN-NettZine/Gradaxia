@extends('layouts.admin')

@section('title', 'Moderasi Laporan')
@section('page-heading', 'Moderasi Laporan')

@section('content')
    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700',
            'reviewed' => 'bg-blue-50 text-blue-700',
            'resolved' => 'bg-green-50 text-green-700',
            'rejected' => 'bg-red-50 text-red-700',
        ];

        $statusLabels = [
            'pending' => 'Menunggu',
            'reviewed' => 'Ditinjau',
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

    <div class="space-y-6">

        {{-- PAGE INTRO --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm text-[#6B7D82]">
                    Kelola dan tinjau laporan ulasan dari mahasiswa.
                </p>
            </div>

            <div class="rounded-xl border border-[#E7ECEC] bg-white px-5 py-3">
                <p class="text-xs text-[#89999C]">Total laporan</p>
                <p class="mt-1 text-2xl font-bold text-[#182B30]">
                    {{ number_format($reports->total()) }}
                </p>
            </div>
        </div>

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- STATUS FILTER --}}
        <div class="rounded-2xl border border-[#E7ECEC] bg-white p-5 shadow-sm">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">

                <select name="status"
                    class="w-full rounded-xl border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-3 text-sm text-[#182B30] outline-none transition focus:border-[#08BDB5] sm:max-w-xs">

                    <option value="">Semua Status</option>

                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach

                </select>

                <button type="submit"
                    class="rounded-xl bg-[#087F83] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#06696D]">
                    Filter Laporan
                </button>

                <a href="{{ route('admin.reports.index') }}"
                    class="rounded-xl border border-[#E7ECEC] px-5 py-3 text-center text-sm font-semibold text-[#52666A] transition hover:bg-[#F8FAFA]">
                    Reset
                </a>

            </form>
        </div>

        {{-- REPORT TABLE --}}
        <div class="overflow-hidden rounded-2xl border border-[#E7ECEC] bg-white shadow-sm">

            <div class="border-b border-[#E7ECEC] px-6 py-5">
                <h2 class="font-bold text-[#182B30]">
                    Daftar Laporan
                </h2>

                <p class="mt-1 text-xs text-[#89999C]">
                    Periksa setiap laporan sebelum mengambil tindakan.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">

                    <thead class="bg-[#F8FAFA] text-xs uppercase tracking-wider text-[#89999C]">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pelapor</th>
                            <th class="px-6 py-4 font-semibold">Jenis Ulasan</th>
                            <th class="px-6 py-4 font-semibold">Alasan</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Ulasan</th>
                            <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F0F4F4]">

                        @forelse ($reports as $report)
                            @php
                                $isProductReview = $report->reportable_type === \App\Models\ProductReview::class;
                                $isStoreReview = $report->reportable_type === \App\Models\StoreReview::class;

                                $reportType = match (true) {
                                    $isProductReview => 'Ulasan Produk',
                                    $isStoreReview => 'Ulasan Toko',
                                    default => 'Tidak Dikenal',
                                };
                            @endphp

                            <tr class="transition hover:bg-[#FAFCFC]">

                                {{-- REPORTER --}}
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#182B30]">
                                        {{ $report->reporter?->name ?? 'Pengguna tidak tersedia' }}
                                    </p>

                                    <p class="mt-1 text-xs text-[#89999C]">
                                        {{ $report->reporter?->email ?? '-' }}
                                    </p>
                                </td>

                                {{-- REPORT TYPE --}}
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-lg bg-[#E8F8F6] px-3 py-1.5 text-xs font-semibold text-[#087F83]">
                                        {{ $reportType }}
                                    </span>
                                </td>

                                {{-- REASON --}}
                                <td class="px-6 py-4">
                                    <span class="font-medium text-[#182B30]">
                                        {{ $reasonLabels[$report->reason] ?? ucfirst(str_replace('_', ' ', $report->reason)) }}
                                    </span>
                                </td>

                                {{-- DATE --}}
                                <td class="whitespace-nowrap px-6 py-4 text-xs text-[#6B7D82]">
                                    {{ $report->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusStyles[$report->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                                    </span>
                                </td>

                                {{-- REVIEW AVAILABILITY --}}
                                <td class="px-6 py-4">
                                    @if ($report->reportable)
                                        <span class="text-xs font-semibold text-green-700">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="text-xs font-semibold text-red-600">
                                            Tidak tersedia
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.reports.show', $report) }}"
                                        class="inline-flex items-center gap-2 rounded-lg bg-[#E8F8F6] px-4 py-2 text-xs font-bold text-[#087F83] transition hover:bg-[#D5F2EF]">
                                        Periksa
                                        <span>→</span>
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">

                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E8F8F6] text-[#087F83]">
                                        <span class="text-2xl">!</span>
                                    </div>

                                    <p class="mt-4 font-semibold text-[#182B30]">
                                        Belum Ada Laporan
                                    </p>

                                    <p class="mt-2 text-sm text-[#89999C]">
                                        Laporan yang masuk akan ditampilkan di sini.
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($reports->hasPages())
                <div class="border-t border-[#E7ECEC] px-6 py-4">
                    {{ $reports->withQueryString()->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection