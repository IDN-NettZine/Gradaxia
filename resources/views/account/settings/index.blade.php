@extends('layouts.student')

@section('content')

    {{-- Header Pengaturan --}}
    <div class="relative mb-6 overflow-hidden rounded-3xl border border-[#E7ECEC] bg-white px-6 py-6 sm:px-8 sm:py-7">

        {{-- Dekorasi latar halus --}}
        <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#08BDB5]/10 blur-3xl">
        </div>
        <div class="pointer-events-none absolute -bottom-20 right-1/4 h-40 w-40 rounded-full bg-[#087F83]/[0.06] blur-3xl">
        </div>
        <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-56 opacity-[0.35] sm:block"
            style="background-image: radial-gradient(circle at 1px 1px, #08BDB5 1px, transparent 0); background-size: 20px 20px; -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent); mask-image: linear-gradient(to left, rgba(0,0,0,0.9), transparent);">
        </div>

        <div class="relative z-10 min-w-0">
            <div
                class="mb-2.5 inline-flex items-center gap-2 rounded-full border border-[#C6EAE4] bg-[#E8F8F6] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#087F83]">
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

    {{-- Settings Content --}}
    <div class="min-w-0 w-full">
        @yield('settings-content')
    </div>

@endsection