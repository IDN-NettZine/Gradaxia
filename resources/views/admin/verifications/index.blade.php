@extends('admin.layouts.app')

@section('title', 'Verifikasi Mahasiswa')
@section('page-heading', 'Verifikasi Mahasiswa')

@section('content')

    {{-- PAGE INTRO --}}
    <div class="mb-7">
        <div class="text-xs font-bold tracking-widest text-[#087F83] mb-2">
            STUDENT MANAGEMENT
        </div>

        <h1 class="text-2xl font-extrabold text-[#182B30]">
            Verifikasi Mahasiswa
        </h1>

        <p class="text-sm text-[#89999C] mt-2">
            Kelola dan periksa pengajuan verifikasi identitas mahasiswa Gradexia.
        </p>
    </div>

    {{-- SEARCH AND FILTER --}}
    <div class="bg-white border border-[#E7ECEC] rounded-2xl p-5 mb-5">

        <form action="{{ route('admin.verifications.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">

            <div class="flex-1">
                <label class="block text-xs font-semibold text-[#6B7D82] mb-2">
                    Cari mahasiswa
                </label>

                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIM, atau email kampus..."
                    class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm focus:border-[#08BDB5] focus:ring-2 focus:ring-[#08BDB5]/10 outline-none">
            </div>

            <div class="w-full md:w-56">
                <label class="block text-xs font-semibold text-[#6B7D82] mb-2">
                    Filter status
                </label>

                <select name="status"
                    class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm bg-white outline-none focus:border-[#08BDB5]">
                    <option value="">Semua Status</option>

                    <option value="not_submitted" @selected($status === 'not_submitted')>
                        Belum Diajukan
                    </option>

                    <option value="pending" @selected($status === 'pending')>
                        Menunggu Review
                    </option>

                    <option value="approved" @selected($status === 'approved')>
                        Disetujui
                    </option>

                    <option value="rejected" @selected($status === 'rejected')>
                        Ditolak
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-[#087F83] text-white text-sm font-semibold hover:bg-[#06696D] transition">
                    Cari
                </button>

                <a href="{{ route('admin.verifications.index') }}"
                    class="px-5 py-3 rounded-xl border border-[#E7ECEC] text-[#6B7D82] text-sm font-semibold hover:bg-[#F8FAFA] transition">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- VERIFICATION TABLE --}}
    <div class="bg-white border border-[#E7ECEC] rounded-2xl overflow-hidden">

        {{-- TABLE HEADER --}}
        <div class="px-6 py-5 border-b border-[#E7ECEC] flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-[#182B30]">
                    Daftar Pengajuan
                </h3>

                <p class="text-xs text-[#89999C] mt-1">
                    Data verifikasi mahasiswa yang terdaftar.
                </p>
            </div>

            <span class="text-xs font-semibold text-[#087F83] bg-[#E8F8F6] px-3 py-2 rounded-lg">
                {{ $verifications->total() }} Data
            </span>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px] text-left">

                <thead class="bg-[#F8FAFA]">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-[#6B7D82]">
                            MAHASISWA
                        </th>

                        <th class="px-6 py-4 text-xs font-bold text-[#6B7D82]">
                            NIM
                        </th>

                        <th class="px-6 py-4 text-xs font-bold text-[#6B7D82]">
                            EMAIL KAMPUS
                        </th>

                        <th class="px-6 py-4 text-xs font-bold text-[#6B7D82]">
                            STATUS EMAIL
                        </th>

                        <th class="px-6 py-4 text-xs font-bold text-[#6B7D82]">
                            STATUS KTM
                        </th>

                        <th class="px-6 py-4 text-xs font-bold text-[#6B7D82]">
                            AKSI
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E7ECEC]">

                    @forelse ($verifications as $verification)
                        <tr class="hover:bg-[#FAFCFC] transition">

                            {{-- MAHASISWA --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-sm text-[#182B30]">
                                    {{ $verification->user?->name ?? 'Pengguna tidak ditemukan' }}
                                </div>

                                <div class="text-xs text-[#89999C] mt-1">
                                    {{ $verification->user?->studentProfile?->studyProgram?->name ?? 'Program studi belum diisi' }}
                                </div>
                            </td>

                            {{-- NIM --}}
                            <td class="px-6 py-4">
                                <span class="text-sm text-[#52666A]">
                                    {{ $verification->user?->studentProfile?->student_number ?? '-' }}
                                </span>
                            </td>

                            {{-- EMAIL --}}
                            <td class="px-6 py-4">
                                <span class="text-sm text-[#52666A]">
                                    {{ $verification->campus_email ?? '-' }}
                                </span>
                            </td>

                            {{-- EMAIL STATUS --}}
                            <td class="px-6 py-4">
                                @if ($verification->campus_email_verified_at)
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#E6F7ED] text-[#15945C] text-xs font-semibold whitespace-nowrap">
                                        Terverifikasi
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#FFF3E2] text-[#C48424] text-xs font-semibold whitespace-nowrap">
                                        Belum Terverifikasi
                                    </span>
                                @endif
                            </td>

                            {{-- KTM STATUS --}}
                            <td class="px-6 py-4">
                                @if ($verification->status === 'approved')
                                    <span
                                        class="inline-flex px-3 py-1.5 rounded-lg bg-[#E6F7ED] text-[#15945C] text-xs font-semibold whitespace-nowrap">
                                        Disetujui
                                    </span>
                                @elseif ($verification->status === 'rejected')
                                    <span
                                        class="inline-flex px-3 py-1.5 rounded-lg bg-[#FDECEC] text-[#D44D4D] text-xs font-semibold whitespace-nowrap">
                                        Ditolak
                                    </span>
                                @elseif ($verification->status === 'pending')
                                    <span
                                        class="inline-flex px-3 py-1.5 rounded-lg bg-[#FFF3E2] text-[#C48424] text-xs font-semibold whitespace-nowrap">
                                        Menunggu Review
                                    </span>
                                @else
                                    <span
                                        class="inline-flex px-3 py-1.5 rounded-lg bg-[#F0F2F2] text-[#718184] text-xs font-semibold whitespace-nowrap">
                                        Belum Diajukan
                                    </span>
                                @endif
                            </td>

                            {{-- ACTION --}}
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.verifications.show', $verification->id) }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#E8F8F6] text-[#087F83] text-xs font-bold hover:bg-[#D3F1ED] transition whitespace-nowrap">
                                    Detail
                                    <span>→</span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">

                                <div class="text-3xl mb-3">⌕</div>

                                <h4 class="font-bold text-[#182B30]">
                                    Data tidak ditemukan
                                </h4>

                                <p class="text-sm text-[#89999C] mt-2">
                                    Belum ada pengajuan yang sesuai dengan pencarian kamu.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="px-6 py-5 border-t border-[#E7ECEC] flex items-center justify-between">
            <p class="text-xs text-[#89999C]">
                Menampilkan {{ $verifications->firstItem() ?? 0 }}
                - {{ $verifications->lastItem() ?? 0 }}
                dari {{ $verifications->total() }} data
            </p>

            @if ($verifications->hasPages())
                {{ $verifications->links() }}
            @endif
        </div>

    </div>

@endsection