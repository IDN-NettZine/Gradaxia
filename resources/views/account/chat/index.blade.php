@extends('layouts.student')

@section('title', 'Pesan')
@section('page-heading', 'Pesan')

@section('content')

    @php
        $totalConversations = method_exists($conversations, 'total')
            ? $conversations->total()
            : $conversations->count();

        $pageItems = method_exists($conversations, 'getCollection')
            ? $conversations->getCollection()
            : collect($conversations);

        $unreadConversationsCount = $pageItems->filter(fn ($c) => ($c->unread_count ?? 0) > 0)->count();
        $totalUnreadMessages = (int) $pageItems->sum(fn ($c) => (int) ($c->unread_count ?? 0));
    @endphp

    <div class="min-w-0 w-full space-y-6">

        {{-- Header Pesan --}}
        <div
            class="relative overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white px-6 py-6 sm:px-8 sm:py-7">

            {{-- Dekorasi latar halus --}}
            <div
                class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#08BDB5]/10 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute -bottom-20 right-1/4 h-40 w-40 rounded-full bg-[#087F83]/[0.06] blur-3xl">
            </div>
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.35] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #08BDB5 1px, transparent 0); background-size: 20px 20px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent);">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div
                        class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                        Gradexia Chat
                    </div>

                    <h1 class="font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Pesan<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <span class="mt-1.5 block max-w-xl text-sm leading-relaxed text-[#6B7D82]">
                        Komunikasi langsung dengan pembeli dan penjual untuk koordinasi produk maupun pertemuan di
                        Gradexia.
                    </span>
                </div>

                @if ($totalConversations > 0)
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2 text-xs font-bold text-[#52666A]">
                            <svg class="h-4 w-4 text-[#087F83]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            <span>{{ $totalConversations }} percakapan</span>
                        </div>

                        @if ($totalUnreadMessages > 0)
                            <div
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3.5 py-2 text-xs font-bold text-[#087F83]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                                <span>{{ $totalUnreadMessages > 99 ? '99+' : $totalUnreadMessages }} belum dibaca</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- Daftar Percakapan --}}
        <div class="overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white">

            @if ($conversations->isEmpty())

                {{-- Tampilan Kosong --}}
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center sm:py-20">
                    <div
                        class="mb-5 flex h-20 w-20 items-center justify-center rounded-3xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            <path d="M8 10h.01" />
                            <path d="M12 10h.01" />
                            <path d="M16 10h.01" />
                        </svg>
                    </div>

                    <h2 class="font-heading text-xl font-extrabold tracking-tight text-[#182B30] sm:text-2xl">
                        Belum Ada Percakapan<span class="text-[#08BDB5]">.</span>
                    </h2>

                    <span class="mt-2 block max-w-sm text-sm leading-relaxed text-[#6B7D82]">
                        Mulai percakapan melalui halaman produk di marketplace untuk bertanya atau berkoordinasi dengan
                        penjual.
                    </span>

                    <a href="{{ route('marketplace.index') }}"
                        class="mt-7 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-7 py-3 text-sm font-bold text-white shadow-lg shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] hover:shadow-[#087F83]/30">
                        <span>Jelajahi Marketplace</span>
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>

            @else

                {{-- Toolbar Pencarian & Filter (Client-Side pada Halaman Aktif) --}}
                <div
                    class="flex flex-col gap-3 border-b border-[#F0F4F4] bg-[#FCFDFD] px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">

                    {{-- Search Input --}}
                    <div
                        class="group relative flex flex-1 items-center rounded-full border border-[#E2EAEA] bg-white px-4 py-2 transition-all focus-within:border-[#08BDB5] focus-within:ring-4 focus-within:ring-[#08BDB5]/15 lg:max-w-md">
                        <svg class="h-4 w-4 shrink-0 text-[#89999C] transition-colors group-focus-within:text-[#087F83]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>

                        <input id="chat-search-input" type="text"
                            placeholder="Cari nama, produk, atau isi pesan..."
                            class="ml-2.5 w-full bg-transparent text-xs font-medium text-[#182B30] placeholder:font-normal placeholder:text-[#9AA8AB] outline-none sm:text-sm">

                        <button id="chat-search-clear" type="button" aria-label="Hapus pencarian"
                            class="ml-2 hidden h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded-full text-[#89999C] transition hover:bg-[#E7ECEC] hover:text-[#182B30]">
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Filter Pills --}}
                    <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter percakapan">
                        <button type="button" data-chat-filter="all" aria-pressed="true"
                            class="cursor-pointer rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3.5 py-1.5 text-xs font-bold text-[#087F83] transition">
                            Semua
                        </button>

                        <button type="button" data-chat-filter="unread" aria-pressed="false"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-transparent bg-[#F4F7F7] px-3.5 py-1.5 text-xs font-semibold text-[#6B7D82] transition hover:bg-[#EBF0F0] hover:text-[#182B30]">
                            <span>Belum Dibaca</span>
                            @if ($unreadConversationsCount > 0)
                                <span
                                    class="inline-flex min-w-[18px] items-center justify-center rounded-full bg-[#08BDB5] px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">
                                    {{ $unreadConversationsCount > 99 ? '99+' : $unreadConversationsCount }}
                                </span>
                            @endif
                        </button>

                        <button type="button" data-chat-filter="buyer" aria-pressed="false"
                            class="cursor-pointer rounded-full border border-transparent bg-[#F4F7F7] px-3.5 py-1.5 text-xs font-semibold text-[#6B7D82] transition hover:bg-[#EBF0F0] hover:text-[#182B30]">
                            Pembelian
                        </button>

                        <button type="button" data-chat-filter="seller" aria-pressed="false"
                            class="cursor-pointer rounded-full border border-transparent bg-[#F4F7F7] px-3.5 py-1.5 text-xs font-semibold text-[#6B7D82] transition hover:bg-[#EBF0F0] hover:text-[#182B30]">
                            Penjualan
                        </button>
                    </div>

                </div>

                {{-- List Item Percakapan --}}
                <div class="divide-y divide-[#F0F4F4]">
                    @foreach ($conversations as $conversation)
                        @php
                            $isBuyer = (int) $conversation->buyer_id === (int) auth()->id();

                            $otherUser = $isBuyer
                                ? $conversation->seller
                                : $conversation->buyer;

                            $otherUserName = $otherUser?->name ?? 'Pengguna Gradexia';
                            $productName = $conversation->product_name ?? 'Produk Gradexia';
                            $lastMessage = $conversation->latestMessage;
                            $lastMessageText = $lastMessage?->message ?? 'Belum ada pesan. Mulai percakapan!';
                            $unreadCount = (int) ($conversation->unread_count ?? 0);
                            $hasUnread = $unreadCount > 0;
                            $productInitial = strtoupper(mb_substr($productName, 0, 1));
                            $searchIndex = mb_strtolower(trim($otherUserName . ' ' . $productName . ' ' . $lastMessageText));
                        @endphp

                        <a href="{{ route('account.chat.show', $conversation) }}"
                            data-chat-item
                            data-role="{{ $isBuyer ? 'buyer' : 'seller' }}"
                            data-unread="{{ $hasUnread ? '1' : '0' }}"
                            data-search="{{ $searchIndex }}"
                            class="group relative flex items-center gap-4 px-5 py-4 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#08BDB5] sm:px-6 sm:py-5 {{ $hasUnread ? 'bg-[#E8F8F6]/45 hover:bg-[#E8F8F6]/75' : 'bg-white hover:bg-[#F8FAFA]' }}">

                            {{-- Indikator garis kiri untuk pesan belum dibaca --}}
                            @if ($hasUnread)
                                <span
                                    class="absolute inset-y-3 left-0 w-1 rounded-r-full bg-gradient-to-b from-[#08BDB5] to-[#087F83]"></span>
                            @endif

                            {{-- Gambar Produk --}}
                            <div
                                class="relative h-14 w-14 shrink-0 overflow-hidden rounded-2xl border border-[#E7ECEC] bg-[#E8F8F6] sm:h-16 sm:w-16">
                                @if ($conversation->product_image)
                                    <img src="{{ Storage::url($conversation->product_image) }}"
                                        alt="{{ $productName }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div
                                        class="hidden h-full w-full items-center justify-center bg-gradient-to-br from-[#E8F8F6] to-[#D4F0EC] font-heading text-xl font-extrabold text-[#087F83]">
                                        {{ $productInitial }}
                                    </div>
                                @else
                                    <div
                                        class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#E8F8F6] to-[#D4F0EC] font-heading text-xl font-extrabold text-[#087F83]">
                                        {{ $productInitial }}
                                    </div>
                                @endif
                            </div>

                            {{-- Informasi Percakapan --}}
                            <div class="min-w-0 flex-1">

                                {{-- Baris Atas: Nama Lawan Bicara + Badge Peran + Waktu --}}
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <h3
                                            class="truncate font-heading text-sm leading-tight text-[#182B30] transition group-hover:text-[#087F83] sm:text-base {{ $hasUnread ? 'font-extrabold' : 'font-bold' }}">
                                            {{ $otherUserName }}
                                        </h3>

                                        <span
                                            class="hidden shrink-0 items-center rounded-full border px-2 py-0.5 text-[10px] font-bold sm:inline-flex {{ $isBuyer ? 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]' : 'border-[#D5E4E7] bg-[#EDF5F7] text-[#355A61]' }}">
                                            {{ $isBuyer ? 'Pembelian' : 'Penjualan' }}
                                        </span>
                                    </div>

                                    @if ($conversation->last_message_at)
                                        <span
                                            title="{{ $conversation->last_message_at->format('d M Y, H:i') }}"
                                            class="shrink-0 whitespace-nowrap text-[11px] {{ $hasUnread ? 'font-bold text-[#087F83]' : 'font-medium text-[#89999C]' }}">
                                            {{ $conversation->last_message_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Baris Tengah: Nama Produk (+ Badge Peran di Mobile) --}}
                                <div class="mt-1 flex min-w-0 items-center gap-2">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#08BDB5]" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                        <path d="M3 6h18" />
                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                    </svg>
                                    <span class="truncate text-xs font-semibold text-[#087F83]">
                                        {{ $productName }}
                                    </span>
                                    <span
                                        class="inline-flex shrink-0 items-center rounded-full border px-1.5 py-0.5 text-[9px] font-bold sm:hidden {{ $isBuyer ? 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]' : 'border-[#D5E4E7] bg-[#EDF5F7] text-[#355A61]' }}">
                                        {{ $isBuyer ? 'Pembelian' : 'Penjualan' }}
                                    </span>
                                </div>

                                {{-- Baris Bawah: Cuplikan Pesan Terakhir + Badge Unread --}}
                                <div class="mt-1.5 flex items-center justify-between gap-3">
                                    <span
                                        class="block min-w-0 flex-1 truncate text-xs sm:text-sm {{ $hasUnread ? 'font-semibold text-[#182B30]' : ($lastMessage ? 'text-[#6B7D82]' : 'italic text-[#9AA8AB]') }}">
                                        {{ $lastMessageText }}
                                    </span>

                                    @if ($hasUnread)
                                        <span
                                            class="inline-flex min-w-[22px] shrink-0 items-center justify-center rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-2 py-0.5 text-[11px] font-extrabold leading-tight text-white shadow-sm shadow-[#08BDB5]/30">
                                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                        </span>
                                    @else
                                        <svg class="h-4 w-4 shrink-0 text-[#C2CED0] transition group-hover:translate-x-0.5 group-hover:text-[#08BDB5]"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m9 18 6-6-6-6" />
                                        </svg>
                                    @endif
                                </div>

                            </div>

                        </a>
                    @endforeach
                </div>

                {{-- Empty State Hasil Filter --}}
                <div id="chat-filter-empty"
                    class="hidden flex-col items-center justify-center px-6 py-14 text-center">
                    <div
                        class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <span class="block font-heading text-base font-extrabold text-[#182B30]">
                        Tidak Ada Percakapan yang Cocok
                    </span>
                    <span class="mt-1 block max-w-xs text-xs leading-relaxed text-[#6B7D82]">
                        Coba ubah kata kunci atau filter untuk melihat percakapan lainnya di halaman ini.
                    </span>
                    <button id="chat-filter-reset" type="button"
                        class="mt-4 inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-4 py-2 text-xs font-bold text-[#087F83] transition hover:border-[#08BDB5]">
                        Reset Filter
                    </button>
                </div>

                {{-- Pagination --}}
                @if ($conversations->hasPages())
                    <div class="border-t border-[#F0F4F4] bg-[#FCFDFD] px-5 py-4 sm:px-6">
                        {{ $conversations->links() }}
                    </div>
                @endif

            @endif

        </div>

    </div>

    {{-- Filter & Pencarian Percakapan Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const items = Array.from(document.querySelectorAll('[data-chat-item]'));
            if (!items.length) return;

            const searchInput = document.getElementById('chat-search-input');
            const clearBtn = document.getElementById('chat-search-clear');
            const filterBtns = Array.from(document.querySelectorAll('[data-chat-filter]'));
            const emptyState = document.getElementById('chat-filter-empty');
            const resetBtn = document.getElementById('chat-filter-reset');

            const activeBtnClasses = ['border-[#C6EAE4]', 'bg-[#E8F8F6]', 'font-bold', 'text-[#087F83]'];
            const inactiveBtnClasses = [
                'border-transparent', 'bg-[#F4F7F7]', 'font-semibold', 'text-[#6B7D82]',
                'hover:bg-[#EBF0F0]', 'hover:text-[#182B30]'
            ];

            let activeFilter = 'all';

            function applyFilter() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', query.length === 0);
                    clearBtn.classList.toggle('flex', query.length > 0);
                }

                items.forEach(function(item) {
                    const role = item.dataset.role || '';
                    const isUnread = item.dataset.unread === '1';
                    const haystack = item.dataset.search || '';

                    const matchFilter =
                        activeFilter === 'all' ||
                        (activeFilter === 'unread' && isUnread) ||
                        role === activeFilter;

                    const matchQuery = query === '' || haystack.includes(query);
                    const isVisible = matchFilter && matchQuery;

                    item.classList.toggle('hidden', !isVisible);
                    if (isVisible) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                    emptyState.classList.toggle('flex', visibleCount === 0);
                }
            }

            function setFilter(nextFilter) {
                activeFilter = nextFilter;

                filterBtns.forEach(function(btn) {
                    const isActive = btn.dataset.chatFilter === nextFilter;
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    if (isActive) {
                        btn.classList.remove(...inactiveBtnClasses);
                        btn.classList.add(...activeBtnClasses);
                    } else {
                        btn.classList.remove(...activeBtnClasses);
                        btn.classList.add(...inactiveBtnClasses);
                    }
                });

                applyFilter();
            }

            filterBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    setFilter(btn.dataset.chatFilter || 'all');
                });
            });

            searchInput?.addEventListener('input', applyFilter);

            clearBtn?.addEventListener('click', function() {
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
                applyFilter();
            });

            resetBtn?.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                setFilter('all');
            });
        });
    </script>

@endsection