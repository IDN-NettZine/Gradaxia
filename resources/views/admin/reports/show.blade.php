@extends('layouts.admin')

@section('title', 'Detail Laporan')
@section('page-heading', 'Detail Laporan')

@section('content')
    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'reviewed' => 'bg-blue-50 text-blue-700 border-blue-200',
            'resolved' => 'bg-green-50 text-green-700 border-green-200',
            'rejected' => 'bg-red-50 text-red-700 border-red-200',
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

        $review = $report->reportable;

        $isProductReview = $review instanceof \App\Models\ProductReview;
        $isStoreReview = $review instanceof \App\Models\StoreReview;
        $isValidReview = $isProductReview || $isStoreReview;

        $isReportOpen = in_array($report->status, ['pending', 'reviewed'], true);
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- BACK BUTTON --}}
        <a href="{{ route('admin.reports.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#087F83] hover:underline">
            ← Kembali ke Daftar Laporan
        </a>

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

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Terdapat kesalahan:</p>

                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- REPORT INFORMATION --}}
        <div class="rounded-2xl border border-[#E7ECEC] bg-white p-6 shadow-sm">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#89999C]">
                        Informasi Laporan
                    </p>

                    <h1 class="mt-2 text-xl font-bold text-[#182B30]">
                        Laporan #{{ $report->id }}
                    </h1>

                    <p class="mt-1 text-sm text-[#6B7D82]">
                        Dikirim
                        {{ $report->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                    </p>
                </div>

                <span
                    class="inline-flex w-fit rounded-full border px-4 py-2 text-xs font-bold {{ $statusStyles[$report->status] ?? 'border-gray-200 bg-gray-100 text-gray-600' }}">
                    {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                </span>
            </div>

            <div class="mt-6 grid gap-5 border-t border-[#E7ECEC] pt-6 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-semibold text-[#89999C]">Nama Pelapor</p>
                    <p class="mt-1 font-semibold text-[#182B30]">
                        {{ $report->reporter?->name ?? 'Tidak tersedia' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#89999C]">Email Pelapor</p>
                    <p class="mt-1 text-sm text-[#52666A]">
                        {{ $report->reporter?->email ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#89999C]">Jenis Laporan</p>
                    <p class="mt-1 font-semibold text-[#182B30]">
                        @if ($isProductReview)
                            Ulasan Produk
                        @elseif ($isStoreReview)
                            Ulasan Toko
                        @else
                            Data Ulasan Tidak Tersedia
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#89999C]">Alasan Pelaporan</p>
                    <p class="mt-1 font-semibold text-[#182B30]">
                        {{ $reasonLabels[$report->reason] ?? ucfirst(str_replace('_', ' ', $report->reason)) }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs font-semibold text-[#89999C]">Keterangan Pelapor</p>

                    <div class="mt-2 rounded-xl bg-[#F8FAFA] p-4 text-sm leading-relaxed text-[#52666A]">
                        {{ $report->description ?: 'Tidak ada keterangan tambahan.' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- REPORTED REVIEW --}}
        <div class="rounded-2xl border border-[#E7ECEC] bg-white p-6 shadow-sm">

            <h2 class="font-bold text-[#182B30]">
                Ulasan yang Dilaporkan
            </h2>

            <p class="mt-1 text-sm text-[#6B7D82]">
                Periksa isi ulasan sebelum mengambil tindakan moderasi.
            </p>

            @if ($isValidReview)

                @php
                    $order = $isProductReview
                        ? $review->orderItem?->order
                        : $review->order;

                    $reviewer = $order?->buyer;
                @endphp

                <div class="mt-5 rounded-xl border border-[#E7ECEC] p-5">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-[#89999C]">Penulis Ulasan</p>
                            <p class="mt-1 font-semibold text-[#182B30]">
                                {{ $reviewer?->name ?? 'Pengguna tidak tersedia' }}
                            </p>
                        </div>

                        <div class="rounded-lg bg-amber-50 px-3 py-2 text-sm font-bold text-amber-700">
                            ★ {{ $review->rating }}/5
                        </div>
                    </div>

                    <div class="mt-5">
                        <p class="text-xs font-semibold text-[#89999C]">Isi Ulasan</p>

                        <div class="mt-2 rounded-xl bg-[#F8FAFA] p-4">
                            <p class="whitespace-pre-line text-sm leading-relaxed text-[#52666A]">
                                {{ $review->comment ?: 'Tidak ada komentar.' }}
                            </p>
                        </div>
                    </div>

                    <p class="mt-4 text-xs text-[#89999C]">
                        Ulasan dibuat
                        {{ $review->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                    </p>

                    <div class="mt-5 border-t border-[#E7ECEC] pt-5">

                        @if ($review->is_hidden)

                                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                                    <p class="font-bold text-red-700">
                                        Ulasan Disembunyikan
                                    </p>

                                    <p class="mt-1 text-sm text-red-700">
                                        Ulasan ini tidak ditampilkan kepada pengguna marketplace.
                                    </p>

                                    <div class="mt-4 space-y-3 text-sm">
                                        <div>
                                            <p class="text-xs text-red-600">Admin yang melakukan moderasi</p>
                                            <p class="mt-1 font-semibold text-red-800">
                                                {{ $review->moderator?->name ?? 'Tidak tersedia' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-red-600">Waktu moderasi</p>
                                            <p class="mt-1 font-semibold text-red-800">
                                                {{ $review->hidden_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-red-600">Alasan</p>
                                            <p class="mt-1 whitespace-pre-line text-red-800">
                                                {{ $review->moderation_reason ?: '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ $isProductReview
                            ? route('admin.reviews.product.unhide', $review)
                            : route('admin.reviews.store.unhide', $review) }}" method="POST" class="mt-4"
                                    onsubmit="return confirm('Yakin ingin menampilkan kembali ulasan ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-xl bg-[#087F83] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#06696D]">
                                        Tampilkan Kembali
                                    </button>
                                </form>

                        @else

                                <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                                    <p class="text-sm font-semibold text-green-700">
                                        Ulasan Aktif
                                    </p>

                                    <p class="mt-1 text-sm text-green-700">
                                        Ulasan ini masih ditampilkan kepada pengguna marketplace.
                                    </p>
                                </div>

                                <form action="{{ $isProductReview
                            ? route('admin.reviews.product.hide', $review)
                            : route('admin.reviews.store.hide', $review) }}" method="POST" class="mt-5 space-y-4"
                                    onsubmit="return confirm('Yakin ingin menyembunyikan ulasan ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label for="moderation_reason" class="mb-2 block text-sm font-semibold text-[#182B30]">
                                            Alasan Menyembunyikan Ulasan
                                        </label>

                                        <textarea name="moderation_reason" id="moderation_reason" rows="4" minlength="5"
                                            maxlength="2000" required
                                            placeholder="Jelaskan alasan mengapa ulasan ini perlu disembunyikan..."
                                            class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm text-[#182B30] outline-none transition focus:border-[#08BDB5] focus:ring-2 focus:ring-[#08BDB5]/20">{{ old('moderation_reason') }}</textarea>

                                        @error('moderation_reason')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700">
                                        Sembunyikan Ulasan
                                    </button>

                                </form>

                        @endif
                    </div>
                </div>

            @else

                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <p class="font-semibold text-amber-800">
                        Ulasan Tidak Tersedia
                    </p>

                    <p class="mt-2 text-sm leading-relaxed text-amber-700">
                        Ulasan yang dilaporkan sudah tidak tersedia atau jenis data tidak dikenali.
                        Data laporan tetap disimpan untuk keperluan pemeriksaan admin.
                    </p>
                </div>

            @endif

        </div>

        {{-- REPORT ADMIN ACTION --}}
        <div class="rounded-2xl border border-[#E7ECEC] bg-white p-6 shadow-sm">

            <h2 class="font-bold text-[#182B30]">
                Tindakan Moderasi Laporan
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-[#6B7D82]">
                Tentukan hasil pemeriksaan berdasarkan bukti dan isi ulasan.
                Menyelesaikan laporan tidak otomatis menyembunyikan ulasan.
                Gunakan tindakan moderasi ulasan secara terpisah jika diperlukan.
            </p>

            @if ($isReportOpen)

                <form action="{{ route('admin.reports.status', $report) }}" method="POST" class="mt-5 space-y-4">

                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Status Laporan
                        </label>

                        <select name="status" id="status" required
                            class="w-full rounded-xl border border-[#E7ECEC] bg-white px-4 py-3 text-sm text-[#182B30] outline-none transition focus:border-[#08BDB5]">

                            @if ($report->status === 'pending')
                                <option value="reviewed" @selected(old('status') === 'reviewed')>
                                    Sedang Ditinjau
                                </option>
                            @elseif ($report->status === 'reviewed')
                                <option value="resolved" @selected(old('status') === 'resolved')>
                                    Selesai
                                </option>

                                <option value="rejected" @selected(old('status') === 'rejected')>
                                    Ditolak
                                </option>
                            @endif

                        </select>

                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="admin_notes" class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Catatan Admin
                        </label>

                        <textarea name="admin_notes" id="admin_notes" rows="4" maxlength="2000"
                            placeholder="Tambahkan catatan hasil pemeriksaan..."
                            class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm text-[#182B30] outline-none transition focus:border-[#08BDB5]">{{ old('admin_notes', $report->admin_notes) }}</textarea>

                        @error('admin_notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-[#087F83] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#06696D]">
                        Simpan Perubahan
                    </button>

                </form>

            @else

                <div class="mt-5 rounded-xl bg-[#F8FAFA] p-5">
                    <p class="text-sm font-semibold text-[#182B30]">
                        Laporan Telah Selesai Diproses
                    </p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-[#89999C]">Admin Pemeriksa</p>
                            <p class="mt-1 text-sm font-semibold text-[#182B30]">
                                {{ $report->admin?->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#89999C]">Tanggal Pemeriksaan</p>
                            <p class="mt-1 text-sm font-semibold text-[#182B30]">
                                {{ $report->reviewed_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-[#E7ECEC] pt-4">
                        <p class="text-xs text-[#89999C]">Catatan Admin</p>

                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#52666A]">
                            {{ $report->admin_notes ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>
                </div>

            @endif

        </div>

    </div>
@endsection