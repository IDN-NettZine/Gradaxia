@extends('layouts.student')

@section('title', 'Percakapan')

@section('page-heading', 'Pesan')

@section('content')

    @php
        $isBuyer = (int) $conversation->buyer_id === (int) auth()->id();

        $otherUser = $isBuyer
            ? $conversation->seller
            : $conversation->buyer;

        $otherUserName = $otherUser?->name ?? 'Pengguna Gradexia';
        $otherUserInitial = strtoupper(mb_substr($otherUserName, 0, 1));
        $productName = $conversation->product_name ?? 'Produk Gradexia';
        $productInitial = strtoupper(mb_substr($productName, 0, 1));
        $hasProductImage = !empty($conversation->product_image);
        $canViewProduct = $conversation->product && $conversation->product->status === 'published';
        $lastDateKey = '';
    @endphp

    <style>
        .gradexia-chat-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .gradexia-chat-scroll::-webkit-scrollbar-thumb {
            background-color: #D7E2E2;
            border-radius: 9999px;
        }
        .gradexia-chat-scroll::-webkit-scrollbar-thumb:hover {
            background-color: #BAC9CA;
        }
        .gradexia-chat-scroll::-webkit-scrollbar-track {
            background-color: transparent;
        }
    </style>

    <div class="min-w-0 w-full">

        <div
            class="flex h-[calc(100dvh-10rem)] min-h-[500px] max-h-[780px] flex-col overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white shadow-sm shadow-[#182B30]/[0.02]">

            {{-- Header Percakapan --}}
            <div
                class="relative z-10 flex items-center gap-3.5 border-b border-[#E7ECEC] bg-white px-4 py-3.5 sm:px-6 sm:py-4">

                {{-- Tombol Kembali --}}
                <a href="{{ route('account.chat.index') }}" aria-label="Kembali ke daftar pesan"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#E7ECEC] bg-[#F8FAFA] text-[#52666A] transition hover:border-[#08BDB5]/50 hover:bg-[#E8F8F6] hover:text-[#087F83]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                </a>

                {{-- Avatar Lawan Bicara --}}
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#08BDB5] to-[#087F83] font-heading text-base font-bold leading-none text-white shadow-sm shadow-[#08BDB5]/20">
                    {{ $otherUserInitial }}
                </div>

                {{-- Nama & Peran --}}
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="truncate font-heading text-sm font-extrabold leading-tight text-[#182B30] sm:text-base">
                            {{ $otherUserName }}
                        </h2>
                        <span
                            class="inline-flex shrink-0 items-center rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $isBuyer ? 'border-[#D5E4E7] bg-[#EDF5F7] text-[#355A61]' : 'border-[#C6EAE4] bg-[#E8F8F6] text-[#087F83]' }}">
                            {{ $isBuyer ? 'Penjual' : 'Pembeli' }}
                        </span>
                    </div>

                    <div class="mt-0.5 flex items-center gap-1.5 text-[11px] font-medium text-[#89999C]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                        <span class="truncate">Percakapan {{ $isBuyer ? 'pembelian' : 'penjualan' }}</span>
                    </div>
                </div>

                {{-- Aksi Lihat Produk (Desktop) --}}
                @if ($canViewProduct)
                    <a href="{{ route('marketplace.show', $conversation->product->slug) }}"
                        class="hidden shrink-0 items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-[#E8F8F6]/70 px-4 py-2 text-xs font-bold text-[#087F83] transition hover:border-[#08BDB5] hover:bg-[#E8F8F6] sm:inline-flex">
                        <span>Lihat Produk</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                @endif

            </div>

            {{-- Strip Konteks Produk --}}
            <div
                class="flex items-center justify-between gap-3 border-b border-[#E7ECEC] bg-[#F8FAFA] px-4 py-2.5 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <div
                        class="h-10 w-10 shrink-0 overflow-hidden rounded-xl border border-[#E7ECEC] bg-[#E8F8F6]">
                        @if ($hasProductImage)
                            <img src="{{ Storage::url($conversation->product_image) }}" alt="{{ $productName }}"
                                class="h-full w-full object-cover"
                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                            <div
                                class="hidden h-full w-full items-center justify-center bg-gradient-to-br from-[#E8F8F6] to-[#D4F0EC] font-heading text-sm font-extrabold text-[#087F83]">
                                {{ $productInitial }}
                            </div>
                        @else
                            <div
                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#E8F8F6] to-[#D4F0EC] font-heading text-sm font-extrabold text-[#087F83]">
                                {{ $productInitial }}
                            </div>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <span
                            class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#89999C]">
                            Membahas Produk
                        </span>
                        <span class="block truncate text-xs font-bold text-[#182B30] sm:text-sm">
                            {{ $productName }}
                        </span>
                    </div>
                </div>

                @if ($canViewProduct)
                    <a href="{{ route('marketplace.show', $conversation->product->slug) }}"
                        class="inline-flex shrink-0 items-center gap-1 rounded-full border border-[#C6EAE4] bg-white px-3 py-1.5 text-[11px] font-bold text-[#087F83] transition hover:border-[#08BDB5] hover:bg-[#E8F8F6] sm:hidden">
                        <span>Produk</span>
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                @endif
            </div>

            {{-- Wrapper Area Pesan (untuk tombol pesan baru melayang) --}}
            <div class="relative min-h-0 flex-1 bg-[#F4F7F7]/70">

                {{-- Pola titik halus latar chat --}}
                <div class="pointer-events-none absolute inset-0 opacity-[0.22]"
                    style="background-image: radial-gradient(circle at 1px 1px, #08BDB5 1px, transparent 0); background-size: 24px 24px;">
                </div>

                {{-- Area Pesan --}}
                <div id="chat-messages"
                    class="gradexia-chat-scroll relative z-10 h-full space-y-3 overflow-y-auto overflow-x-hidden px-4 py-5 sm:px-6">

                    @forelse ($messages as $message)
                        @php
                            $isMine = (int) $message->sender_id === (int) auth()->id();
                            $messageDate = $message->created_at;
                            $dateKey = $messageDate->format('Y-m-d');
                            $showDateSeparator = $dateKey !== $lastDateKey;

                            if ($showDateSeparator) {
                                $dateLabel = $messageDate->isToday()
                                    ? 'Hari ini'
                                    : ($messageDate->isYesterday()
                                        ? 'Kemarin'
                                        : $messageDate->translatedFormat('d M Y'));
                                $lastDateKey = $dateKey;
                            }
                        @endphp

                        @if ($showDateSeparator)
                            <div class="flex justify-center py-2" data-date-separator="{{ $dateKey }}">
                                <span
                                    class="inline-flex items-center rounded-full border border-[#E2EAEA] bg-white/90 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C] shadow-xs backdrop-blur-xs">
                                    {{ $dateLabel }}
                                </span>
                            </div>
                        @endif

                        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}"
                            data-message-id="{{ $message->id }}" data-message-date="{{ $dateKey }}">

                            <div
                                class="max-w-[85%] rounded-2xl px-4 py-2.5 shadow-sm sm:max-w-[72%] {{ $isMine ? 'rounded-br-md bg-gradient-to-br from-[#089B96] to-[#087F83] text-white shadow-[#087F83]/15' : 'rounded-bl-md border border-[#E7ECEC] bg-white text-[#182B30] shadow-[#182B30]/[0.03]' }}">

                                <div class="break-words whitespace-pre-wrap text-sm leading-relaxed">{{ $message->message }}</div>

                                <div
                                    class="mt-1.5 flex items-center justify-end gap-1 text-[10px] font-medium {{ $isMine ? 'text-white/75' : 'text-[#89999C]' }}">
                                    <span>{{ $messageDate->format('H:i') }}</span>
                                </div>

                            </div>

                        </div>

                    @empty
                        <div id="empty-message"
                            class="flex h-full flex-col items-center justify-center px-6 py-12 text-center">
                            <div
                                class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl border border-[#C6EAE4] bg-white text-[#087F83] shadow-sm">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                    <path d="M8 10h.01" />
                                    <path d="M12 10h.01" />
                                    <path d="M16 10h.01" />
                                </svg>
                            </div>
                            <span class="block font-heading text-base font-extrabold text-[#182B30]">
                                Belum Ada Pesan
                            </span>
                            <span class="mt-1 block max-w-xs text-xs leading-relaxed text-[#6B7D82]">
                                Mulai percakapan sekarang untuk menanyakan detail produk atau menyepakati lokasi
                                pertemuan.
                            </span>
                        </div>
                    @endforelse

                </div>

                {{-- Tombol Scroll ke Bawah saat ada pesan baru --}}
                <button type="button" id="scroll-bottom-btn"
                    class="absolute bottom-4 left-1/2 z-20 hidden -translate-x-1/2 cursor-pointer items-center gap-1.5 rounded-full border border-[#C6EAE4] bg-white px-4 py-2 text-xs font-bold text-[#087F83] shadow-lg shadow-[#182B30]/10 transition hover:bg-[#E8F8F6]">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14" />
                        <path d="m19 12-7 7-7-7" />
                    </svg>
                    <span>Pesan baru</span>
                </button>

            </div>

            {{-- Area Composer --}}
            <div class="border-t border-[#E7ECEC] bg-white px-4 py-3 sm:px-6 sm:py-4">

                {{-- Pesan Error --}}
                <div id="chat-error"
                    class="mb-2.5 hidden items-center gap-2 rounded-xl border border-red-200 bg-red-50/90 px-3.5 py-2 text-xs font-medium text-red-600">
                    <svg class="h-4 w-4 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="8" y2="12" />
                        <line x1="12" x2="12.01" y1="16" y2="16" />
                    </svg>
                    <span id="chat-error-text"></span>
                </div>

                {{-- Form Kirim Pesan --}}
                <form id="chat-form" class="flex items-end gap-2.5 sm:gap-3">
                    @csrf

                    <div
                        class="flex min-w-0 flex-1 items-end rounded-3xl border border-[#E2EAEA] bg-[#F8FAFA] px-4 py-2 transition-all focus-within:border-[#08BDB5] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#08BDB5]/15">
                        <textarea id="message-input" name="message" rows="1" maxlength="5000" autocomplete="off"
                            placeholder="Tulis pesan..." required
                            class="gradexia-chat-scroll max-h-32 w-full min-w-0 resize-none bg-transparent py-1 text-sm leading-relaxed text-[#182B30] placeholder:text-[#9AA8AB] outline-none"></textarea>
                    </div>

                    <button type="submit" id="send-button" aria-label="Kirim pesan"
                        class="inline-flex h-11 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#08BDB5] to-[#087F83] px-5 text-sm font-bold text-white shadow-md shadow-[#08BDB5]/25 transition-all hover:-translate-y-0.5 hover:from-[#087F83] hover:to-[#044B4E] active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 sm:px-6">
                        <svg id="send-spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span class="hidden sm:inline">Kirim</span>
                        <svg id="send-icon" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m22 2-7 20-4-9-9-4Z" />
                            <path d="M22 2 11 13" />
                        </svg>
                    </button>
                </form>

                <div class="mt-2 flex items-center justify-between gap-2 px-1 text-[10px] font-medium text-[#9AA8AB]">
                    <span class="hidden sm:inline">Tekan Enter untuk kirim &bull; Shift + Enter untuk baris baru</span>
                    <span class="sm:hidden">Enter untuk kirim</span>
                    <span id="char-counter" class="hidden">0/5000</span>
                </div>

            </div>

        </div>

    </div>

    {{-- JavaScript Chat --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const currentUserId = Number(@json(auth()->id()));

            const messagesContainer = document.getElementById('chat-messages');
            const form = document.getElementById('chat-form');
            const input = document.getElementById('message-input');
            const sendButton = document.getElementById('send-button');
            const sendIcon = document.getElementById('send-icon');
            const sendSpinner = document.getElementById('send-spinner');
            const errorBox = document.getElementById('chat-error');
            const errorText = document.getElementById('chat-error-text');
            const charCounter = document.getElementById('char-counter');
            const scrollBottomBtn = document.getElementById('scroll-bottom-btn');

            const sendUrl = @json(route('account.chat.send', $conversation));
            const fetchUrl = @json(route('account.chat.fetch', $conversation));

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                || form.querySelector('input[name="_token"]')?.value;

            let lastMessageId = Number(@json($messages->max('id') ?? 0));
            let lastDateKey = @json($lastDateKey);
            let polling = false;
            let pollingInterval = null;

            function showError(message) {
                if (!errorBox || !errorText) return;
                errorText.textContent = message;
                errorBox.classList.remove('hidden');
                errorBox.classList.add('flex');
            }

            function hideError() {
                if (!errorBox || !errorText) return;
                errorText.textContent = '';
                errorBox.classList.add('hidden');
                errorBox.classList.remove('flex');
            }

            function isNearBottom() {
                return (
                    messagesContainer.scrollHeight -
                    messagesContainer.scrollTop -
                    messagesContainer.clientHeight
                ) < 120;
            }

            function scrollToBottom(smooth = false) {
                messagesContainer.scrollTo({
                    top: messagesContainer.scrollHeight,
                    behavior: smooth ? 'smooth' : 'auto'
                });
                hideScrollButton();
            }

            function showScrollButton() {
                if (!scrollBottomBtn) return;
                scrollBottomBtn.classList.remove('hidden');
                scrollBottomBtn.classList.add('inline-flex');
            }

            function hideScrollButton() {
                if (!scrollBottomBtn) return;
                scrollBottomBtn.classList.add('hidden');
                scrollBottomBtn.classList.remove('inline-flex');
            }

            function getLocalDateKey(dateObj) {
                const year = dateObj.getFullYear();
                const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                const day = String(dateObj.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            function formatDateLabel(dateObj) {
                const today = new Date();
                const yesterday = new Date();
                yesterday.setDate(today.getDate() - 1);

                const key = getLocalDateKey(dateObj);
                if (key === getLocalDateKey(today)) return 'Hari ini';
                if (key === getLocalDateKey(yesterday)) return 'Kemarin';

                return dateObj.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }

            function appendDateSeparatorIfNeeded(dateObj) {
                const key = getLocalDateKey(dateObj);
                if (key === lastDateKey) return;
                if (messagesContainer.querySelector(`[data-date-separator="${key}"]`)) {
                    lastDateKey = key;
                    return;
                }

                const sepWrapper = document.createElement('div');
                sepWrapper.className = 'flex justify-center py-2';
                sepWrapper.dataset.dateSeparator = key;

                const pill = document.createElement('span');
                pill.className =
                    'inline-flex items-center rounded-full border border-[#E2EAEA] bg-white/90 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-[#89999C] shadow-xs backdrop-blur-xs';
                pill.textContent = formatDateLabel(dateObj);

                sepWrapper.appendChild(pill);
                messagesContainer.appendChild(sepWrapper);
                lastDateKey = key;
            }

            function resizeInput() {
                input.style.height = 'auto';
                input.style.height = Math.min(input.scrollHeight, 128) + 'px';

                if (charCounter) {
                    const len = input.value.length;
                    charCounter.textContent = `${len}/5000`;
                    charCounter.classList.toggle('hidden', len < 3500);
                    charCounter.classList.toggle('text-red-500', len >= 4900);
                }
            }

            // Menampilkan pesan ke halaman.
            function appendMessage(message, forceScroll = false) {
                // Mencegah pesan tampil dua kali.
                if (messagesContainer.querySelector(`[data-message-id="${message.id}"]`)) {
                    lastMessageId = Math.max(lastMessageId, Number(message.id));
                    return;
                }

                const shouldAutoScroll = forceScroll || isNearBottom();
                const emptyMessage = document.getElementById('empty-message');
                if (emptyMessage) {
                    emptyMessage.remove();
                }

                const createdAt = message.created_at ? new Date(message.created_at) : new Date();
                const safeDate = Number.isNaN(createdAt.getTime()) ? new Date() : createdAt;
                appendDateSeparatorIfNeeded(safeDate);

                const isMine = Number(message.sender_id) === currentUserId;

                const wrapper = document.createElement('div');
                wrapper.className = `flex ${isMine ? 'justify-end' : 'justify-start'}`;
                wrapper.dataset.messageId = message.id;
                wrapper.dataset.messageDate = getLocalDateKey(safeDate);

                const bubble = document.createElement('div');
                bubble.className = `max-w-[85%] rounded-2xl px-4 py-2.5 shadow-sm sm:max-w-[72%] ${
                    isMine
                        ? 'rounded-br-md bg-gradient-to-br from-[#089B96] to-[#087F83] text-white shadow-[#087F83]/15'
                        : 'rounded-bl-md border border-[#E7ECEC] bg-white text-[#182B30] shadow-[#182B30]/[0.03]'
                }`;

                const text = document.createElement('div');
                text.className = 'break-words whitespace-pre-wrap text-sm leading-relaxed';
                // textContent mencegah pesan pengguna dieksekusi sebagai HTML.
                text.textContent = message.message;

                const timeRow = document.createElement('div');
                timeRow.className = `mt-1.5 flex items-center justify-end gap-1 text-[10px] font-medium ${
                    isMine ? 'text-white/75' : 'text-[#89999C]'
                }`;

                const timeSpan = document.createElement('span');
                timeSpan.textContent = safeDate
                    .toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    })
                    .replace('.', ':');

                timeRow.appendChild(timeSpan);
                bubble.append(text, timeRow);
                wrapper.appendChild(bubble);
                messagesContainer.appendChild(wrapper);

                lastMessageId = Math.max(lastMessageId, Number(message.id));

                if (shouldAutoScroll || isMine) {
                    scrollToBottom(true);
                } else {
                    showScrollButton();
                }
            }

            // Mengambil pesan baru dari server.
            async function fetchMessages() {
                if (polling || document.hidden) {
                    return;
                }

                polling = true;

                try {
                    const response = await fetch(`${fetchUrl}?after=${lastMessageId}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Gagal mengambil pesan.');
                    }

                    const data = await response.json();
                    if (Array.isArray(data.messages)) {
                        data.messages.forEach(function(msg) {
                            appendMessage(msg, false);
                        });
                    }
                } catch (error) {
                    console.error('Chat polling:', error);
                } finally {
                    polling = false;
                }
            }

            // Auto-resize & Enter untuk kirim (Shift + Enter untuk baris baru).
            input.addEventListener('input', resizeInput);
            input.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
                    event.preventDefault();
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                    }
                }
            });

            // Sembunyikan tombol pesan baru ketika pengguna scroll ke bawah.
            messagesContainer.addEventListener('scroll', function() {
                if (isNearBottom()) {
                    hideScrollButton();
                }
            });

            scrollBottomBtn?.addEventListener('click', function() {
                scrollToBottom(true);
            });

            // Mengirim pesan.
            form.addEventListener('submit', async function(event) {
                event.preventDefault();

                const message = input.value.trim();
                if (!message) {
                    return;
                }

                if (!csrfToken) {
                    showError('CSRF token tidak ditemukan.');
                    return;
                }

                sendButton.disabled = true;
                input.disabled = true;
                sendSpinner?.classList.remove('hidden');
                sendIcon?.classList.add('hidden');
                hideError();

                try {
                    const response = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ message: message })
                    });

                    const data = await response.json().catch(function() {
                        return {};
                    });

                    if (!response.ok) {
                        throw new Error(data.message || 'Pesan gagal dikirim.');
                    }

                    // Tampilkan pesan dari respons server.
                    appendMessage(data.message, true);
                    input.value = '';
                    resizeInput();
                } catch (error) {
                    showError(error.message || 'Pesan gagal dikirim.');
                } finally {
                    sendButton.disabled = false;
                    input.disabled = false;
                    sendSpinner?.classList.add('hidden');
                    sendIcon?.classList.remove('hidden');
                    input.focus();
                }
            });

            // Scroll saat halaman pertama kali dibuka.
            scrollToBottom(false);

            // Polling setiap 3 detik & segarkan saat tab aktif kembali.
            pollingInterval = setInterval(fetchMessages, 3000);
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) fetchMessages();
            });

            // Bersihkan interval ketika pengguna meninggalkan halaman.
            window.addEventListener('beforeunload', function() {
                clearInterval(pollingInterval);
            });

        });
    </script>

@endsection