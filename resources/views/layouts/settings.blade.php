@extends('layouts.student')

@section('content')

    @php
        $isProfileRoute = request()->routeIs('account.profile.*');
        $isVerificationRoute = request()->routeIs('account.verification*');

        $sectionChip = match (true) {
            $isProfileRoute => 'Profil Saya',
            $isVerificationRoute => 'Verifikasi Mahasiswa',
            default => 'Pengaturan Akun',
        };
    @endphp

    <style>
        /* ============================================================== */
        /* SCOPED SETTINGS LAYOUT STYLES & SMOOTH ANIMATIONS              */
        /* ============================================================== */
        #gx-settings-root {
            --gx-s-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --gx-s-spring: cubic-bezier(0.16, 1, 0.3, 1);
            overflow-x: clip;
        }

        /* Ambient drift halus pada orb header */
        @keyframes gxSettingsDriftA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(-12px, 10px, 0) scale(1.06);
            }
        }

        @keyframes gxSettingsDriftB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(14px, -8px, 0) scale(1.08);
            }
        }

        /* Napas halus pada ornamen lingkaran konsentris */
        @keyframes gxSettingsRingBreath {
            0%, 100% {
                transform: scale(1) rotate(0deg);
                opacity: 0.55;
            }
            50% {
                transform: scale(1.04) rotate(2deg);
                opacity: 0.85;
            }
        }

        /* Dot status hidup halus */
        @keyframes gxSettingsPulseDot {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.38);
                opacity: 0.55;
            }
        }

        /* Entrance mikro-stagger isi header (fill-mode: backwards -> lepas transform otomatis) */
        @keyframes gxSettingsItemIn {
            from {
                opacity: 0;
                transform: translate3d(0, 10px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .gx-s-orb-a {
            animation: gxSettingsDriftA 13s ease-in-out infinite;
        }

        .gx-s-orb-b {
            animation: gxSettingsDriftB 16s ease-in-out infinite;
        }

        .gx-s-rings {
            transform-origin: 75% 75%;
            animation: gxSettingsRingBreath 9s ease-in-out infinite;
        }

        .gx-s-dot-pulse {
            animation: gxSettingsPulseDot 2.6s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: no-preference) {
            #gx-settings-header .gx-s-hitem {
                animation: gxSettingsItemIn 0.52s var(--gx-s-ease) backwards;
            }
            #gx-settings-header .gx-s-hitem[data-h-i="1"] { animation-delay: 0.06s; }
            #gx-settings-header .gx-s-hitem[data-h-i="2"] { animation-delay: 0.12s; }
            #gx-settings-header .gx-s-hitem[data-h-i="3"] { animation-delay: 0.18s; }
            #gx-settings-header .gx-s-hitem[data-h-i="4"] { animation-delay: 0.22s; }
        }

        /* Slide-in reveal (aktif hanya saat JS siap -> fallback 100% aman) */
        #gx-settings-root.gx-s-anim-ready .gx-s-reveal:not(.gx-s-settled) {
            opacity: 0;
            transform: translate3d(0, 26px, 0) scale(0.988);
            will-change: opacity, transform;
            transition-property: opacity, transform !important;
            transition-duration: 0.64s, 0.76s !important;
            transition-timing-function: var(--gx-s-ease), var(--gx-s-spring) !important;
        }

        #gx-settings-root.gx-s-anim-ready .gx-s-reveal[data-s-reveal="down"]:not(.gx-s-settled) {
            transform: translate3d(0, -16px, 0) scale(0.99);
        }

        #gx-settings-root.gx-s-anim-ready .gx-s-reveal[data-s-reveal="left"]:not(.gx-s-settled) {
            transform: translate3d(0, 22px, 0) scale(0.988);
        }

        #gx-settings-root.gx-s-anim-ready .gx-s-reveal[data-s-reveal="right"]:not(.gx-s-settled) {
            transform: translate3d(0, 22px, 0) scale(0.988);
        }

        @media (min-width: 1024px) {
            #gx-settings-root.gx-s-anim-ready .gx-s-reveal[data-s-reveal="left"]:not(.gx-s-settled) {
                transform: translate3d(-26px, 0, 0) scale(0.99);
            }

            #gx-settings-root.gx-s-anim-ready .gx-s-reveal[data-s-reveal="right"]:not(.gx-s-settled) {
                transform: translate3d(26px, 0, 0) scale(0.99);
            }
        }

        #gx-settings-root.gx-s-anim-ready .gx-s-reveal[data-s-reveal="scale"]:not(.gx-s-settled) {
            transform: translate3d(0, 18px, 0) scale(0.965);
        }

        /* Diletakkan setelah modifier arah agar selalu menang saat .gx-s-in aktif */
        #gx-settings-root.gx-s-anim-ready .gx-s-reveal.gx-s-in:not(.gx-s-settled) {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Polish halus tanpa menimpa warna/style aktif milik view anak */
        #gx-settings-nav-card a,
        #gx-settings-nav-card button {
            transition:
                background-color 0.2s var(--gx-s-ease),
                border-color 0.2s var(--gx-s-ease),
                color 0.2s var(--gx-s-ease),
                box-shadow 0.2s var(--gx-s-ease),
                transform 0.2s var(--gx-s-ease);
        }

        #gx-settings-nav-card a:focus-visible,
        #gx-settings-nav-card button:focus-visible {
            outline: 2px solid rgba(8, 127, 131, 0.35);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            #gx-settings-root.gx-s-anim-ready .gx-s-reveal:not(.gx-s-settled) {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                will-change: auto !important;
            }

            .gx-s-orb-a,
            .gx-s-orb-b,
            .gx-s-rings,
            .gx-s-dot-pulse,
            #gx-settings-header .gx-s-hitem {
                animation: none !important;
            }
        }
    </style>

    <div id="gx-settings-root" data-no-reveal class="space-y-5 sm:space-y-6">

        {{-- ============================================================ --}}
        {{-- HEADER PENGATURAN (serasi dengan Keranjang & Layout Gradexia) --}}
        {{-- ============================================================ --}}
        <header id="gx-settings-header" data-s-reveal="down"
            class="gx-s-reveal relative overflow-hidden rounded-2xl border border-[#DCE8E8] bg-[#EFF5F5] px-5 py-5 sm:px-7 sm:py-6">

            {{-- Dekorasi latar halus --}}
            <div aria-hidden="true"
                class="gx-s-orb-a pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-[#08BDB5]/[0.13] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="gx-s-orb-b pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-[#087F83]/[0.07] blur-2xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.26] sm:block"
                style="background-image: radial-gradient(circle at 1px 1px, #087F83 1px, transparent 0); background-size: 18px 18px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.85), transparent);">
            </div>
            <svg class="gx-s-rings pointer-events-none absolute -bottom-10 -right-8 hidden h-44 w-44 sm:block"
                viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <circle cx="150" cy="150" r="115" stroke="#08BDB5" stroke-width="1" stroke-opacity="0.22" />
                <circle cx="150" cy="150" r="82" stroke="#087F83" stroke-width="1" stroke-opacity="0.18" />
                <circle cx="150" cy="150" r="50" stroke="#08BDB5" stroke-width="1.5" stroke-opacity="0.24" />
            </svg>

            <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="min-w-0">
                    <div data-h-i="1"
                        class="gx-s-hitem mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C3E6E2] bg-white/85 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-[#087F83] backdrop-blur-sm">
                        <span class="gx-s-dot-pulse h-1.5 w-1.5 rounded-full bg-[#08BDB5]" aria-hidden="true"></span>
                        Akun Gradexia
                    </div>

                    <h1 data-h-i="2"
                        class="gx-s-hitem font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                        Pengaturan<span class="text-[#08BDB5]">.</span>
                    </h1>

                    <p data-h-i="3" class="gx-s-hitem mt-1.5 max-w-xl text-sm leading-relaxed text-[#52666A]">
                        Kelola informasi, identitas, dan pengaturan akun kamu.
                    </p>
                </div>

                <div data-h-i="4"
                    class="gx-s-hitem inline-flex w-fit shrink-0 items-center gap-2.5 rounded-full border border-[#CFDCDC] bg-white/95 px-4 py-2 text-xs font-semibold text-[#2E4348] shadow-sm shadow-[#043F42]/[0.04] backdrop-blur-sm">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#E8F8F6] text-[#087F83]">
                        @if ($isProfileRoute)
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M20 21a8 8 0 0 0-16 0" />
                            </svg>
                        @elseif ($isVerificationRoute)
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        @else
                            <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                        @endif
                    </span>
                    <span class="text-[#043F42]">{{ $sectionChip }}</span>
                </div>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- LAYOUT KONTEN PENGATURAN                                     --}}
        {{-- ============================================================ --}}
        @hasSection('settings-nav')
            <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12 lg:gap-6">

                {{-- Navigasi Settings (sticky anchor terpisah dari animasi transform) --}}
                <aside aria-label="Menu pengaturan" class="min-w-0 lg:sticky lg:top-24 lg:col-span-3">
                    <div id="gx-settings-nav-card" data-s-reveal="left"
                        class="gx-s-reveal rounded-2xl border border-[#DCE5E5] bg-white p-3 shadow-sm shadow-[#043F42]/[0.04]">
                        @yield('settings-nav')
                    </div>
                </aside>

                {{-- Settings Content --}}
                <div id="gx-settings-content" class="min-w-0 lg:col-span-9">
                    @yield('settings-content')
                </div>

            </div>
        @else
            {{-- Settings Content (Full Width tanpa kolom kosong) --}}
            <div id="gx-settings-content" class="min-w-0 w-full">
                @yield('settings-content')
            </div>
        @endif

    </div>

    {{-- ================================================================ --}}
    {{-- SCOPED SMOOTH ENTRANCE & SCROLL REVEAL SCRIPT                    --}}
    {{-- ================================================================ --}}
    <script>
        (function() {
            const root = document.getElementById('gx-settings-root');
            if (!root) return;

            const prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (prefersReduced || typeof IntersectionObserver === 'undefined') {
                return;
            }

            const SKIP_TAGS = new Set([
                'SCRIPT', 'STYLE', 'TEMPLATE', 'NOSCRIPT', 'DIALOG', 'SVG', 'PATH', 'CIRCLE',
                'RECT', 'LINE', 'POLYLINE', 'POLYGON', 'BR', 'HR', 'INPUT', 'SELECT',
                'TEXTAREA', 'OPTION', 'LINK', 'META', 'THEAD', 'TBODY', 'TFOOT', 'TR', 'TH',
                'TD', 'COLGROUP', 'COL'
            ]);

            const ATOMIC_TAGS = new Set([
                'ARTICLE', 'DETAILS', 'BLOCKQUOTE', 'FIGURE', 'TABLE',
                'H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'P'
            ]);

            function hasOverlayOrStickyDescendant(el) {
                const nodes = el.querySelectorAll(
                    '[class*="sticky"], [class*="fixed"], [role="dialog"], [aria-modal="true"]'
                );
                for (let i = 0; i < nodes.length; i++) {
                    const node = nodes[i];
                    if (node.getAttribute('role') === 'dialog' || node.getAttribute('aria-modal') === 'true') {
                        return true;
                    }
                    if (node.classList.contains('fixed') || node.classList.contains('sticky')) {
                        return true;
                    }
                    const pos = window.getComputedStyle(node).position;
                    if (pos === 'sticky' || pos === 'fixed') return true;
                }
                return false;
            }

            function isCardLike(el) {
                const cs = window.getComputedStyle(el);
                const bg = cs.backgroundColor;
                const hasBg = Boolean(bg && bg !== 'rgba(0, 0, 0, 0)' && bg !== 'transparent');
                const hasBorder = (parseFloat(cs.borderTopWidth) || 0) >= 1 &&
                    (parseFloat(cs.borderLeftWidth) || 0) >= 1 &&
                    cs.borderTopColor !== 'rgba(0, 0, 0, 0)' &&
                    cs.borderTopColor !== 'transparent';
                const hasShadow = Boolean(cs.boxShadow && cs.boxShadow !== 'none');
                return hasBg && (hasBorder || hasShadow) && el.getBoundingClientRect().height >= 40;
            }

            function canAnimateEl(el) {
                if (!el || el.nodeType !== 1) return false;
                if (SKIP_TAGS.has(el.tagName)) return false;
                if (el.hasAttribute('data-no-reveal')) return false;
                if (el.hasAttribute('hidden') || el.getAttribute('aria-hidden') === 'true') return false;
                if (el.classList.contains('hidden') || el.classList.contains('fixed')) return false;
                const role = el.getAttribute('role');
                if (role === 'dialog' || role === 'menu' || role === 'listbox' || role === 'tooltip') return false;
                if (el.getAttribute('aria-modal') === 'true') return false;
                const cs = window.getComputedStyle(el);
                if (cs.display === 'none' || cs.visibility === 'hidden') return false;
                if (cs.position === 'fixed' || cs.position === 'sticky' || cs.position === 'absolute') return false;
                const rect = el.getBoundingClientRect();
                if (rect.width < 18 || rect.height < 16) return false;
                return true;
            }

            function settle(el) {
                clearTimeout(el._gxSettingsTimer);
                el.classList.add('gx-s-settled');
                el.style.transitionDelay = '';
            }

            function reveal(el, delayMs) {
                if (el.classList.contains('gx-s-in') || el.classList.contains('gx-s-settled')) return;
                if (delayMs > 0) el.style.transitionDelay = delayMs + 'ms';
                el.classList.add('gx-s-in');
                clearTimeout(el._gxSettingsTimer);
                el._gxSettingsTimer = setTimeout(() => settle(el), delayMs + 900);
            }

            function markEl(el, dir, staggerMs) {
                if (el.dataset.gxSManaged === '1') return;
                el.dataset.gxSManaged = '1';
                el.classList.add('gx-s-reveal');
                if (dir && !el.hasAttribute('data-s-reveal')) {
                    el.setAttribute('data-s-reveal', dir);
                }
                if (staggerMs > 0) {
                    el.dataset.gxSStagger = String(staggerMs);
                }

                el.addEventListener('transitionend', function(e) {
                    if (e.target !== el || e.propertyName !== 'transform') return;
                    if (el.classList.contains('gx-s-in')) settle(el);
                });
            }

            function collectContentTargets(container, depth, insideGrid) {
                if (!container || depth > 6) return;
                const children = Array.from(container.children).filter(canAnimateEl);
                if (!children.length) return;

                let seq = 0;
                children.forEach(function(el) {
                    if (el.dataset.gxSManaged === '1') return;

                    const hasOverlayOrSticky = hasOverlayOrStickyDescendant(el);
                    const wrapsTable = Boolean(el.querySelector(':scope > table'));

                    if (wrapsTable && !hasOverlayOrSticky) {
                        markEl(el, 'up', Math.min(seq * 60, 300));
                        seq++;
                        return;
                    }

                    if (!hasOverlayOrSticky && isCardLike(el)) {
                        const dir =
                            insideGrid && children.length === 2 && el.getBoundingClientRect().height > 120
                                ? (seq === 0 ? 'left' : 'right')
                                : 'up';
                        markEl(el, dir, Math.min(seq * 60, 300));
                        seq++;
                        return;
                    }

                    if (ATOMIC_TAGS.has(el.tagName) && !hasOverlayOrSticky) {
                        markEl(el, 'up', Math.min(seq * 50, 260));
                        seq++;
                        return;
                    }

                    const cs = window.getComputedStyle(el);
                    const sub = Array.from(el.children).filter(canAnimateEl);
                    const rect = el.getBoundingClientRect();
                    const isGrid = (cs.display === 'grid' || cs.display === 'inline-grid') && sub.length >= 2;
                    const shouldRecurse =
                        sub.length > 0 &&
                        depth < 5 &&
                        (hasOverlayOrSticky ||
                            isGrid ||
                            el.tagName === 'FORM' ||
                            el.tagName === 'SECTION' ||
                            el.tagName === 'UL' ||
                            el.tagName === 'OL' ||
                            (sub.length === 1 && el.tagName === 'DIV') ||
                            rect.height > Math.min(window.innerHeight * 0.56, 440));

                    if (shouldRecurse) {
                        collectContentTargets(el, depth + 1, isGrid);
                        seq = 0;
                    } else if (!hasOverlayOrSticky) {
                        markEl(el, 'up', Math.min(seq * 60, 300));
                        seq++;
                    }
                });
            }

            const io = new IntersectionObserver(function(entries) {
                const entering = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort(function(a, b) {
                        const dy = a.boundingClientRect.top - b.boundingClientRect.top;
                        return Math.abs(dy) > 24 ? dy : (a.boundingClientRect.left - b.boundingClientRect.left);
                    });

                entering.forEach(function(entry, idx) {
                    io.unobserve(entry.target);
                    const baseDelay = Number(entry.target.dataset.gxSStagger) || 0;
                    reveal(entry.target, Math.min(baseDelay || idx * 60, 300));
                });
            }, {
                root: null,
                rootMargin: '0px 0px -24px 0px',
                threshold: 0.01
            });

            const contentEl = document.getElementById('gx-settings-content');

            function scanAndObserve() {
                if (contentEl) {
                    collectContentTargets(contentEl, 0, false);
                }

                // Pastikan header & kartu nav juga terdaftar pada transitionend listener
                root.querySelectorAll('.gx-s-reveal').forEach(function(el) {
                    if (el.dataset.gxSManaged !== '1') {
                        markEl(el, el.getAttribute('data-s-reveal') || 'up', 0);
                    }
                });

                root.classList.add('gx-s-anim-ready');

                const targets = Array.from(root.querySelectorAll('.gx-s-reveal'));
                const vh = window.innerHeight || 800;
                const initial = [];

                targets.forEach(function(el) {
                    if (el.dataset.gxSObserved === '1') return;
                    el.dataset.gxSObserved = '1';

                    const rect = el.getBoundingClientRect();
                    if (rect.bottom <= 0) {
                        settle(el);
                    } else if (rect.top < vh * 0.96) {
                        initial.push(el);
                    } else {
                        io.observe(el);
                    }
                });

                if (initial.length) {
                    requestAnimationFrame(function() {
                        requestAnimationFrame(function() {
                            initial
                                .sort(function(a, b) {
                                    const ra = a.getBoundingClientRect();
                                    const rb = b.getBoundingClientRect();
                                    const dy = ra.top - rb.top;
                                    return Math.abs(dy) > 24 ? dy : (ra.left - rb.left);
                                })
                                .forEach(function(el, idx) {
                                    reveal(el, Math.min(idx * 65, 300));
                                });
                        });
                    });
                }
            }

            scanAndObserve();

            // Safety net jika pengguna scroll cepat ke dasar halaman
            let scrollRaf = null;
            window.addEventListener('scroll', function() {
                if (scrollRaf) return;
                scrollRaf = requestAnimationFrame(function() {
                    const vh = window.innerHeight || 800;
                    const nearBottom =
                        (window.scrollY + vh) >= (document.documentElement.scrollHeight - 90);
                    root.querySelectorAll('.gx-s-reveal:not(.gx-s-in):not(.gx-s-settled)').forEach(function(el, idx) {
                        const rect = el.getBoundingClientRect();
                        if (nearBottom || rect.bottom < vh) {
                            reveal(el, Math.min(idx * 50, 220));
                        }
                    });
                    scrollRaf = null;
                });
            }, {
                passive: true
            });

            // Tangkap kartu baru yang mungkin dirender dinamis di halaman pengaturan
            if (contentEl && typeof MutationObserver !== 'undefined') {
                let mutTimer = null;
                new MutationObserver(function(mutations) {
                    const hasAddedEl = mutations.some((m) =>
                        Array.from(m.addedNodes).some((n) => n.nodeType === 1)
                    );
                    if (!hasAddedEl) return;
                    clearTimeout(mutTimer);
                    mutTimer = setTimeout(scanAndObserve, 80);
                }).observe(contentEl, {
                    childList: true,
                    subtree: true
                });
            }
        })();
    </script>

@endsection