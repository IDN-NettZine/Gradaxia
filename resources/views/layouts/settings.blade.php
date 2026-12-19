@extends('layouts.student')

@section('content')
    {{-- HEADER PENGATURAN --}}
    <div class="relative mb-6 overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white px-6 py-6 sm:px-8 sm:py-7">

        {{-- Aksen latar lembut --}}
        <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#08BDB5]/10 blur-3xl">
        </div>
        <div class="pointer-events-none absolute -bottom-20 right-1/3 h-40 w-40 rounded-full bg-[#087F83]/[0.06] blur-3xl">
        </div>
        <svg class="pointer-events-none absolute -bottom-10 -right-8 hidden h-44 w-44 opacity-40 sm:block"
            viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <circle cx="150" cy="150" r="115" stroke="#08BDB5" stroke-width="1" stroke-opacity="0.18" />
            <circle cx="150" cy="150" r="82" stroke="#087F83" stroke-width="1" stroke-opacity="0.16" />
            <circle cx="150" cy="150" r="50" stroke="#08BDB5" stroke-width="1.5" stroke-opacity="0.20" />
        </svg>

        <div class="relative z-10 min-w-0">
            <div
                class="mb-2 inline-flex items-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#08BDB5]"></span>
                Akun Gradexia
            </div>

            <h1 class="font-heading text-2xl font-extrabold tracking-tight text-[#182B30] sm:text-3xl">
                Pengaturan<span class="text-[#08BDB5]">.</span>
            </h1>

            <span class="mt-1.5 block max-w-xl text-sm leading-relaxed text-[#6B7D82]">
                Kelola informasi, identitas, dan pengaturan akun kamu.
            </span>
        </div>
    </div>

    {{-- LAYOUT KONTEN PENGATURAN --}}
    @hasSection('settings-nav')
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">

            {{-- Navigasi Settings (Sidebar Floating) --}}
            <aside class="rounded-3xl border border-[#E7ECEC] bg-white p-3 lg:sticky lg:top-24 lg:col-span-3">
                @yield('settings-nav')
            </aside>

            {{-- Settings Content --}}
            <div class="min-w-0 lg:col-span-9">
                @yield('settings-content')
            </div>

        </div>
    @else
        {{-- Settings Content (Full Width tanpa kolom kosong) --}}
        <div class="min-w-0 w-full">
            @yield('settings-content')
        </div>
    @endif
@endsection