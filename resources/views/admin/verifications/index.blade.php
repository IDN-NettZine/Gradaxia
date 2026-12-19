@extends('layouts.admin')

@section('title', 'Verifikasi Mahasiswa')
@section('page-heading', 'Verifikasi Mahasiswa')

@section('content')

    @php
        $totalCount = $verifications->total();
        $approvedCount = $verifications->where('status', 'approved')->count();
        $pendingCount = $verifications->where('status', 'pending')->count();
        $rejectedCount = $verifications->where('status', 'rejected')->count();
    @endphp

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div
            class="mb-5 flex items-center gap-3 rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] px-5 py-3.5 text-sm font-medium text-[#087F83]">
            <span
                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#087F83] text-xs font-bold text-white">
                ✓
            </span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div
            class="mb-5 flex items-center gap-3 rounded-2xl border border-[#F5C6C6] bg-[#FDECEC] px-5 py-3.5 text-sm font-medium text-[#D44D4D]">
            <span
                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#D44D4D] text-xs font-bold text-white">
                !
            </span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- TOP PAGE HEADER --}}
    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-[#182B30]">
                Verifikasi Mahasiswa
            </h1>
            <p class="mt-1.5 text-sm text-[#89999C]">
                Kelola dan periksa pengajuan verifikasi identitas mahasiswa Gradexia.
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-2.5">
            <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}"
                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#087F83] to-[#065F63] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-95">
                <span>•</span>
                Review Pending
            </a>

            <a href="{{ route('admin.verifications.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-[#E7ECEC] bg-white px-5 py-2.5 text-sm font-semibold text-[#182B30] transition hover:bg-[#F8FAFA]">
                Semua Data
            </a>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Pengajuan --}}
        <div
            class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#08BDB5] via-[#087F83] to-[#044B4E] p-6 text-white shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-medium text-white/90">Total Pengajuan</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-sm font-bold text-[#087F83]">
                    ↗
                </span>
            </div>
            <div class="text-4xl font-extrabold tracking-tight">{{ $totalCount }}</div>
            <div class="mt-3 inline-flex items-center gap-1.5 text-xs text-white/80">
                <span class="rounded-full bg-white/15 px-2 py-0.5 font-semibold text-white">Live</span>
                <span>Semua data terdaftar</span>
            </div>
        </div>

        {{-- Disetujui --}}
        <a href="{{ route('admin.verifications.index', ['status' => 'approved']) }}"
            class="group rounded-3xl border border-[#E7ECEC] bg-white p-6 transition hover:border-[#08BDB5]/50">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#182B30]">Disetujui</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7ECEC] text-sm text-[#182B30] transition group-hover:border-[#08BDB5]/40 group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]">
                    ↗
                </span>
            </div>
            <div class="text-4xl font-extrabold tracking-tight text-[#182B30]">{{ $approvedCount }}</div>
            <div class="mt-3 flex items-center gap-1.5 text-xs text-[#89999C]">
                <span class="rounded-full bg-[#E6F7ED] px-2 py-0.5 font-semibold text-[#15945C]">Verified</span>
                <span>Di halaman ini</span>
            </div>
        </a>

        {{-- Menunggu Review --}}
        <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}"
            class="group rounded-3xl border border-[#E7ECEC] bg-white p-6 transition hover:border-[#08BDB5]/50">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#182B30]">Menunggu Review</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7ECEC] text-sm text-[#182B30] transition group-hover:border-[#08BDB5]/40 group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]">
                    ↗
                </span>
            </div>
            <div class="text-4xl font-extrabold tracking-tight text-[#182B30]">{{ $pendingCount }}</div>
            <div class="mt-3 flex items-center gap-1.5 text-xs text-[#89999C]">
                <span class="rounded-full bg-[#FFF3E2] px-2 py-0.5 font-semibold text-[#C48424]">Pending</span>
                <span>Perlu tindakan</span>
            </div>
        </a>

        {{-- Ditolak --}}
        <a href="{{ route('admin.verifications.index', ['status' => 'rejected']) }}"
            class="group rounded-3xl border border-[#E7ECEC] bg-white p-6 transition hover:border-[#08BDB5]/50">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#182B30]">Ditolak</span>
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-[#E7ECEC] text-sm text-[#182B30] transition group-hover:border-[#08BDB5]/40 group-hover:bg-[#E8F8F6] group-hover:text-[#087F83]">
                    ↗
                </span>
            </div>
            <div class="text-4xl font-extrabold tracking-tight text-[#182B30]">{{ $rejectedCount }}</div>
            <div class="mt-3 flex items-center gap-1.5 text-xs text-[#89999C]">
                <span class="rounded-full bg-[#FDECEC] px-2 py-0.5 font-semibold text-[#D44D4D]">Rejected</span>
                <span>Di halaman ini</span>
            </div>
        </a>

    </div>

    {{-- MAIN TABLE CARD --}}
    <div class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white">

        {{-- HEADER + SEARCH & FILTER --}}
        <div class="flex flex-col justify-between gap-4 border-b border-[#E7ECEC] px-6 py-5 lg:flex-row lg:items-center">
            <div>
                <div class="flex items-center gap-2.5">
                    <h3 class="text-lg font-bold text-[#182B30]">Daftar Pengajuan</h3>
                    <span class="rounded-full bg-[#E8F8F6] px-2.5 py-1 text-xs font-semibold text-[#087F83]">
                        {{ $verifications->total() }} Data
                    </span>
                </div>
                <p class="mt-1 text-xs text-[#89999C]">
                    Data verifikasi mahasiswa yang terdaftar di Gradexia.
                </p>
            </div>

            <form action="{{ route('admin.verifications.index') }}" method="GET"
                class="flex flex-col items-stretch gap-2.5 sm:flex-row sm:items-center">

                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-[#89999C]">⌕</span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIM, email..."
                        class="w-full rounded-full border border-[#E7ECEC] bg-[#F8FAFA] py-2.5 pl-9 pr-4 text-sm text-[#182B30] placeholder:text-[#89999C] outline-none transition focus:border-[#08BDB5] focus:bg-white focus:ring-2 focus:ring-[#08BDB5]/10 sm:w-64">
                </div>

                <select name="status"
                    class="rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2.5 text-sm text-[#52666A] outline-none transition focus:border-[#08BDB5] focus:bg-white">
                    <option value="">Semua Status</option>
                    <option value="not_submitted" @selected($status === 'not_submitted')>Belum Diajukan</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu Review</option>
                    <option value="approved" @selected($status === 'approved')>Disetujui</option>
                    <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="cursor-pointer rounded-full bg-[#087F83] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#06696D]">
                        Cari
                    </button>

                    @if ($search || $status)
                        <a href="{{ route('admin.verifications.index') }}"
                            class="rounded-full border border-[#E7ECEC] px-4 py-2.5 text-sm font-semibold text-[#6B7D82] transition hover:bg-[#F8FAFA]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left">
                <thead>
                    <tr class="border-b border-[#E7ECEC] bg-[#FAFCFC]">
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">
                            Mahasiswa
                        </th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">
                            NIM
                        </th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">
                            Email Kampus
                        </th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">
                            Status Email
                        </th>
                        <th class="px-6 py-3.5 text-[11px] font-bold uppercase tracking-wider text-[#89999C]">
                            Status KTM
                        </th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-[#89999C]">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F0F4F4]">
                    @forelse ($verifications as $verification)
                        @php
                            $studentName = $verification->user?->name ?? 'Pengguna tidak ditemukan';
                            $initial = strtoupper(mb_substr($studentName, 0, 1));
                        @endphp
                        <tr class="transition hover:bg-[#F8FAFA]">

                            {{-- MAHASISWA --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-sm font-bold text-[#087F83]">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-[#182B30]">
                                            {{ $studentName }}
                                        </div>
                                        <div class="mt-0.5 text-xs text-[#89999C]">
                                            {{ $verification->user?->studentProfile?->studyProgram?->name ?? 'Program studi belum diisi' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- NIM --}}
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-[#52666A]">
                                    {{ $verification->user?->studentProfile?->student_number ?? '-' }}
                                </span>
                            </td>

                            {{-- EMAIL --}}
                            <td class="px-6 py-4">
                                <span class="text-sm text-[#52666A]">
                                    {{ $verification->campus_email ?? '-' }}
                                </span>
                            </td>

                            {{-- STATUS EMAIL --}}
                            <td class="px-6 py-4">
                                @if ($verification->campus_email_verified_at)
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F7ED] px-3 py-1 text-xs font-semibold text-[#15945C] whitespace-nowrap">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#15945C]"></span>
                                        Terverifikasi
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#FFF3E2] px-3 py-1 text-xs font-semibold text-[#C48424] whitespace-nowrap">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#C48424]"></span>
                                        Belum Terverifikasi
                                    </span>
                                @endif
                            </td>

                            {{-- STATUS KTM --}}
                            <td class="px-6 py-4">
                                @if ($verification->status === 'approved')
                                    <span
                                        class="inline-flex items-center rounded-full bg-[#E6F7ED] px-3 py-1 text-xs font-semibold text-[#15945C] whitespace-nowrap">
                                        Disetujui
                                    </span>
                                @elseif ($verification->status === 'rejected')
                                    <span
                                        class="inline-flex items-center rounded-full bg-[#FDECEC] px-3 py-1 text-xs font-semibold text-[#D44D4D] whitespace-nowrap">
                                        Ditolak
                                    </span>
                                @elseif ($verification->status === 'pending')
                                    <span
                                        class="inline-flex items-center rounded-full bg-[#FFF3E2] px-3 py-1 text-xs font-semibold text-[#C48424] whitespace-nowrap">
                                        Menunggu Review
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center rounded-full bg-[#F0F2F2] px-3 py-1 text-xs font-semibold text-[#718184] whitespace-nowrap">
                                        Belum Diajukan
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI: BUKA POPUP MODAL --}}
                            <td class="px-6 py-4 text-right">
                                <button type="button" data-modal-open="verification-modal-{{ $verification->id }}"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#E7ECEC] bg-white px-4 py-2 text-xs font-semibold text-[#182B30] transition hover:border-[#087F83] hover:bg-[#087F83] hover:text-white whitespace-nowrap">
                                    Detail
                                    <span>↗</span>
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div
                                    class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#E7ECEC] bg-[#F8FAFA] text-2xl text-[#89999C]">
                                    ⌕
                                </div>
                                <h4 class="font-bold text-[#182B30]">
                                    Data tidak ditemukan
                                </h4>
                                <p class="mt-1 text-sm text-[#89999C]">
                                    Belum ada pengajuan yang sesuai dengan pencarian kamu.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div
            class="flex flex-col justify-between gap-3 border-t border-[#E7ECEC] bg-[#FAFCFC] px-6 py-4 sm:flex-row sm:items-center">
            <p class="text-xs text-[#89999C]">
                Menampilkan
                <span
                    class="font-semibold text-[#182B30]">{{ $verifications->firstItem() ?? 0 }}–{{ $verifications->lastItem() ?? 0 }}</span>
                dari
                <span class="font-semibold text-[#182B30]">{{ $verifications->total() }}</span>
                data
            </p>

            @if ($verifications->hasPages())
                {{ $verifications->links() }}
            @endif
        </div>

    </div>

    {{-- RENDER POPUP MODAL DI LUAR KARTU TABEL --}}
    @foreach ($verifications as $verification)
        @include('admin.components.verification-detail-modal', ['verification' => $verification])
    @endforeach

@endsection