@php
    $modalId = 'verification-modal-' . $verification->id;
    $studentName = $verification->user?->name ?? '-';
    $initial = $studentName !== '-' ? strtoupper(mb_substr($studentName, 0, 1)) : '?';
    $emailVerified = (bool) $verification->campus_email_verified_at;
    $ktmUploaded = (bool) $verification->ktm_path;
    $completedChecks = ($emailVerified ? 1 : 0) + ($ktmUploaded ? 1 : 0);
    $canApprove = $emailVerified && $ktmUploaded;
    $isThisModalOld = (string) old('verification_id') === (string) $verification->id;

    $statusLabel = match ($verification->status) {
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'pending' => 'Menunggu Review',
        'not_submitted' => 'Belum Diajukan',
        default => ucfirst(str_replace('_', ' ', (string) $verification->status)),
    };
@endphp

{{-- MODAL OVERLAY --}}
<div id="{{ $modalId }}" role="dialog" aria-modal="true"
    aria-labelledby="verification-modal-title-{{ $verification->id }}" data-modal-backdrop
    @if ($isThisModalOld && $errors->any()) data-auto-open="true" @endif
    class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#182B30]/45 p-3 backdrop-blur-[3px] sm:p-6">

    {{-- MODAL PANEL --}}
    <div
        class="relative flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-3xl border border-[#E7ECEC] bg-[#F8FAFA] shadow-2xl">

        {{-- HEADER MODAL --}}
        <div
            class="flex shrink-0 items-start justify-between gap-4 border-b border-[#E7ECEC] bg-white px-5 py-4 sm:items-center sm:px-6 sm:py-5">
            <div class="min-w-0">
                <div
                    class="mb-1 inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                    Student Verification
                </div>
                <h2 id="verification-modal-title-{{ $verification->id }}"
                    class="truncate text-lg font-extrabold tracking-tight text-[#182B30] sm:text-xl">
                    Detail Verifikasi Mahasiswa
                </h2>
            </div>

            <div class="flex shrink-0 items-center gap-2.5">
                @switch($verification->status)
                    @case('approved')
                        <span
                            class="hidden items-center gap-1.5 rounded-full bg-[#E6F7ED] px-3.5 py-1.5 text-xs font-semibold text-[#15945C] whitespace-nowrap sm:inline-flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#15945C]"></span>
                            {{ $statusLabel }}
                        </span>
                    @break

                    @case('rejected')
                        <span
                            class="hidden items-center gap-1.5 rounded-full bg-[#FDECEC] px-3.5 py-1.5 text-xs font-semibold text-[#D44D4D] whitespace-nowrap sm:inline-flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D44D4D]"></span>
                            {{ $statusLabel }}
                        </span>
                    @break

                    @case('pending')
                        <span
                            class="hidden items-center gap-1.5 rounded-full bg-[#FFF3E2] px-3.5 py-1.5 text-xs font-semibold text-[#C48424] whitespace-nowrap sm:inline-flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#C48424]"></span>
                            {{ $statusLabel }}
                        </span>
                    @break

                    @default
                        <span
                            class="hidden items-center gap-1.5 rounded-full bg-[#F0F2F2] px-3.5 py-1.5 text-xs font-semibold text-[#718184] whitespace-nowrap sm:inline-flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#718184]"></span>
                            {{ $statusLabel }}
                        </span>
                @endswitch

                <button type="button" data-modal-close="{{ $modalId }}" aria-label="Tutup popup"
                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#E7ECEC] bg-white text-[#6B7D82] transition hover:bg-[#F8FAFA] hover:text-[#182B30]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- BODY MODAL (SCROLLABLE) --}}
        <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">

            {{-- ERROR VALIDASI KHUSUS MODAL INI --}}
            @if ($isThisModalOld && $errors->any())
                <div class="rounded-2xl border border-[#F5C6C6] bg-[#FDECEC] px-4 py-3.5 text-sm text-[#D44D4D]">
                    <div class="mb-1 flex items-center gap-2 font-bold">
                        <span
                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#D44D4D] text-[11px] text-white">
                            !
                        </span>
                        Terjadi kesalahan validasi
                    </div>
                    <ul class="list-disc space-y-1 pl-7 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- BENTO GRID --}}
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                {{-- KOLOM KIRI --}}
                <div class="space-y-4 lg:col-span-7">

                    {{-- INFORMASI MAHASISWA --}}
                    <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                        <div
                            class="mb-4 flex flex-col gap-3 border-b border-[#F0F4F4] pb-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#E8F8F6] text-sm font-extrabold text-[#087F83]">
                                    {{ $initial }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-bold text-[#182B30]">
                                        {{ $studentName }}
                                    </h3>
                                    <p class="mt-0.5 truncate text-xs text-[#89999C]">
                                        {{ $verification->user?->studentProfile?->studyProgram?->name ?? 'Program studi belum diisi' }}
                                    </p>
                                </div>
                            </div>

                            <span
                                class="w-fit rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-3 py-1 text-[11px] font-semibold text-[#52666A]">
                                NIM: {{ $verification->user?->studentProfile?->student_number ?? '-' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            <div class="rounded-2xl bg-[#F8FAFA] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#89999C]">Nama Lengkap</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#182B30]">{{ $studentName }}</p>
                            </div>

                            <div class="rounded-2xl bg-[#F8FAFA] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#89999C]">NIM</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#182B30]">
                                    {{ $verification->user?->studentProfile?->student_number ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-[#F8FAFA] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#89999C]">Program Studi</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#182B30]">
                                    {{ $verification->user?->studentProfile?->studyProgram?->name ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-[#F8FAFA] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#89999C]">Email Kampus</p>
                                <p class="mt-0.5 break-all text-sm font-semibold text-[#182B30]">
                                    {{ $verification->campus_email ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-[#F8FAFA] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#89999C]">Tahun Masuk</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#182B30]">
                                    {{ $verification->user?->studentProfile?->enrollment_year ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-[#F8FAFA] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#89999C]">Nomor Telepon</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#182B30]">
                                    {{ $verification->user?->studentProfile?->phone ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- DOKUMEN KTM --}}
                    <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                        <div class="mb-3.5 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-[#182B30]">Dokumen KTM</h3>
                            @if ($ktmUploaded)
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F7ED] px-2.5 py-1 text-[11px] font-semibold text-[#15945C]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#15945C]"></span>
                                    Tersedia
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#FFF3E2] px-2.5 py-1 text-[11px] font-semibold text-[#C48424]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#C48424]"></span>
                                    Belum Ada
                                </span>
                            @endif
                        </div>

                        @if ($ktmUploaded)
                            <div
                                class="flex flex-col gap-3 rounded-2xl border border-[#D3F1ED] bg-[#F2FBF9] p-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-bold text-[#182B30]">Dokumen KTM telah diunggah</p>
                                    <p class="mt-0.5 text-xs text-[#52666A]">
                                        Buka di tab baru untuk memverifikasi nama dan NIM.
                                    </p>
                                </div>

                                <a href="{{ route('admin.verifications.ktm', $verification->id) }}" target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-full bg-[#087F83] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#06696D] whitespace-nowrap">
                                    Lihat KTM
                                    <span>↗</span>
                                </a>
                            </div>
                        @else
                            <div
                                class="rounded-2xl border border-dashed border-[#F0D3A8] bg-[#FFF8EE] px-4 py-6 text-center">
                                <p class="text-xs font-semibold text-[#C48424]">
                                    Mahasiswa belum mengunggah dokumen KTM.
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- ALASAN PENOLAKAN (JIKA ADA) --}}
                    @if ($verification->rejection_reason)
                        <div class="rounded-3xl border border-[#F5C6C6] bg-[#FDECEC] p-5">
                            <div class="mb-1.5 flex items-center gap-2">
                                <span
                                    class="flex h-5 w-5 items-center justify-center rounded-full bg-[#D44D4D] text-[11px] font-bold text-white">
                                    !
                                </span>
                                <h3 class="text-sm font-bold text-[#B33737]">Alasan Penolakan</h3>
                            </div>
                            <p class="whitespace-pre-line text-xs leading-relaxed text-[#D44D4D]">
                                {{ $verification->rejection_reason }}
                            </p>
                        </div>
                    @endif

                </div>

                {{-- KOLOM KANAN --}}
                <div class="space-y-4 lg:col-span-5">

                    {{-- KELENGKAPAN SYARAT --}}
                    <div
                        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#08BDB5] via-[#087F83] to-[#044B4E] p-5 text-white shadow-sm">
                        <div
                            class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-white/10 blur-2xl">
                        </div>

                        <div class="relative z-10">
                            <div class="mb-2.5 flex items-center justify-between">
                                <span class="text-xs font-medium text-white/90">Kelengkapan Syarat</span>
                                <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                    {{ $canApprove ? 'Siap Review' : 'Belum Lengkap' }}
                                </span>
                            </div>

                            <div class="text-3xl font-extrabold tracking-tight">
                                {{ $completedChecks }}/2
                            </div>

                            <p class="mt-1 text-xs text-white/80">
                                {{ $canApprove ? 'Email kampus terverifikasi dan dokumen KTM tersedia.' : 'Menunggu kelengkapan syarat verifikasi.' }}
                            </p>

                            <div class="mt-4 space-y-2 text-xs">
                                <div class="flex items-center justify-between rounded-2xl bg-white/10 px-3.5 py-2">
                                    <span class="text-white/90">Email Kampus</span>
                                    <span class="font-bold {{ $emailVerified ? 'text-[#9DF7F2]' : 'text-[#FFE2B3]' }}">
                                        {{ $emailVerified ? '✓ Terverifikasi' : 'Belum' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between rounded-2xl bg-white/10 px-3.5 py-2">
                                    <span class="text-white/90">Dokumen KTM</span>
                                    <span class="font-bold {{ $ktmUploaded ? 'text-[#9DF7F2]' : 'text-[#FFE2B3]' }}">
                                        {{ $ktmUploaded ? '✓ Diunggah' : 'Belum' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- STATUS VERIFIKASI --}}
                    <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                        <h3 class="mb-3 text-sm font-bold text-[#182B30]">Status Verifikasi</h3>

                        <div class="divide-y divide-[#F0F4F4] text-xs">
                            <div class="flex items-center justify-between gap-3 py-3">
                                <span class="text-[#89999C]">Email Kampus</span>
                                @if ($emailVerified)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-[#E6F7ED] px-2.5 py-0.5 font-semibold text-[#15945C] whitespace-nowrap">
                                        Terverifikasi
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-[#FFF3E2] px-2.5 py-0.5 font-semibold text-[#C48424] whitespace-nowrap">
                                        Belum Terverifikasi
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-3 py-3">
                                <span class="text-[#89999C]">Status KTM</span>
                                <strong class="font-semibold text-[#182B30]">{{ $statusLabel }}</strong>
                            </div>

                            <div class="flex items-center justify-between gap-3 py-3">
                                <span class="text-[#89999C]">Tanggal Pengajuan</span>
                                <strong class="text-right font-semibold text-[#182B30]">
                                    {{ $verification->created_at?->format('d M Y, H:i') ?? '-' }}
                                </strong>
                            </div>

                            <div class="flex items-center justify-between gap-3 pt-3">
                                <span class="text-[#89999C]">Tanggal Ditinjau</span>
                                <strong class="text-right font-semibold text-[#182B30]">
                                    {{ $verification->reviewed_at?->format('d M Y, H:i') ?? '-' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- KEPUTUSAN VERIFIKASI --}}
            @if ($verification->status === 'pending')
                <div class="rounded-3xl border border-[#E7ECEC] bg-white p-5">
                    <div class="mb-4">
                        <h3 class="text-base font-bold text-[#182B30]">Keputusan Verifikasi</h3>
                        <p class="mt-0.5 text-xs text-[#89999C]">
                            Pastikan seluruh informasi mahasiswa dan dokumen KTM sudah diperiksa.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                        {{-- SETUJUI --}}
                        <div
                            class="flex flex-col justify-between rounded-2xl border border-[#D3F1ED] bg-[#F2FBF9] p-4 lg:col-span-5">
                            <div>
                                <span
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#E6F7ED] text-xs font-bold text-[#15945C]">
                                    ✓
                                </span>
                                <h4 class="mt-2.5 text-sm font-bold text-[#182B30]">Setujui Pengajuan</h4>
                                <p class="mt-1 text-xs leading-relaxed text-[#52666A]">
                                    Akun mahasiswa akan ditandai terverifikasi di Gradexia.
                                </p>

                                @if (!$emailVerified || !$ktmUploaded)
                                    <div
                                        class="mt-3 space-y-1 rounded-xl border border-[#F0D3A8] bg-[#FFF8EE] px-3 py-2 text-[11px] font-medium text-[#C48424]">
                                        @if (!$emailVerified)
                                            <p>• Email kampus belum diverifikasi.</p>
                                        @endif
                                        @if (!$ktmUploaded)
                                            <p>• Dokumen KTM belum tersedia.</p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <form action="{{ route('admin.verifications.approve', $verification->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menyetujui verifikasi mahasiswa ini?')" class="mt-4">
                                @csrf
                                <button type="submit" @disabled(!$canApprove)
                                    class="w-full cursor-pointer rounded-full bg-gradient-to-r from-[#087F83] to-[#044B4E] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:opacity-95 disabled:cursor-not-allowed disabled:opacity-50">
                                    Setujui Pengajuan
                                </button>
                            </form>
                        </div>

                        {{-- TOLAK --}}
                        <div class="rounded-2xl border border-[#E7ECEC] bg-[#FAFCFC] p-4 lg:col-span-7">
                            <form action="{{ route('admin.verifications.reject', $verification->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')" class="space-y-3">
                                @csrf
                                <input type="hidden" name="verification_id" value="{{ $verification->id }}">

                                <div>
                                    <label for="rejection_reason_{{ $verification->id }}"
                                        class="block text-sm font-bold text-[#182B30]">
                                        Tolak Pengajuan
                                    </label>
                                    <p class="mt-0.5 text-xs text-[#89999C]">
                                        Jelaskan alasan penolakan agar mahasiswa dapat memperbaikinya.
                                    </p>
                                </div>

                                <textarea id="rejection_reason_{{ $verification->id }}" name="rejection_reason" rows="3" minlength="10"
                                    maxlength="1000" required placeholder="Jelaskan alasan pengajuan ditolak..."
                                    class="w-full resize-y rounded-2xl border border-[#E7ECEC] bg-white px-4 py-2.5 text-sm text-[#182B30] placeholder:text-[#89999C] outline-none transition focus:border-[#D44D4D] focus:ring-2 focus:ring-[#D44D4D]/15">{{ $isThisModalOld ? old('rejection_reason') : '' }}</textarea>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="w-full cursor-pointer rounded-full bg-[#D44D4D] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#B83B3B] sm:w-auto">
                                        Tolak Pengajuan
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            @else
                <div
                    class="flex flex-col gap-3 rounded-3xl border border-[#E7ECEC] bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#182B30]">Pengajuan Sudah Diproses</h3>
                        <p class="mt-0.5 text-xs text-[#89999C]">
                            Diproses pada:
                            <strong class="font-semibold text-[#52666A]">
                                {{ $verification->reviewed_at?->format('d M Y, H:i') ?? '-' }}
                            </strong>
                        </p>
                    </div>

                    <span
                        class="inline-flex w-fit items-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-3.5 py-1.5 text-xs font-bold text-[#182B30]">
                        Status: {{ $statusLabel }}
                    </span>
                </div>
            @endif

        </div>
    </div>
</div>

@once
    <script>
        (() => {
            const openModal = (modal) => {
                if (!modal) return;
                document.querySelectorAll('[data-modal-backdrop]:not(.hidden)').forEach((el) => {
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                });
                if (modal.parentElement !== document.body) {
                    document.body.appendChild(modal);
                }
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            };

            const closeModal = (modal) => {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            };

            document.addEventListener('click', (e) => {
                const openTrigger = e.target.closest('[data-modal-open]');
                if (openTrigger) {
                    const target = document.getElementById(openTrigger.getAttribute('data-modal-open'));
                    openModal(target);
                    return;
                }

                const closeTrigger = e.target.closest('[data-modal-close]');
                if (closeTrigger) {
                    const target = document.getElementById(closeTrigger.getAttribute('data-modal-close'));
                    closeModal(target);
                    return;
                }

                if (e.target.hasAttribute('data-modal-backdrop')) {
                    closeModal(e.target);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const opened = document.querySelector('[data-modal-backdrop]:not(.hidden)');
                    closeModal(opened);
                }
            });

            const autoOpen = () => {
                const target = document.querySelector('[data-modal-backdrop][data-auto-open="true"]');
                if (target) openModal(target);
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', autoOpen);
            } else {
                autoOpen();
            }
        })();
    </script>
@endonce