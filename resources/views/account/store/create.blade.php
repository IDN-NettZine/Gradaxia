@extends('layouts.student')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">

        <div class="mb-8">
            <a href="{{ route('account.dashboard') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-[#087F83]">
                <span>←</span>
                Kembali ke Dashboard
            </a>

            <div class="mt-6">
                <span class="rounded-full bg-[#E8F8F6] px-3 py-1 text-xs font-bold text-[#087F83]">
                    Gradaxia
                </span>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[#182B30]">
                    Mulai Toko Pertamamu
                </h1>

                <p class="mt-2 text-gray-500">
                    Buat toko dan mulai jual produk atau jasa kepada sesama mahasiswa PCR.
                </p>
            </div>
        </div>

        <div class="rounded-2xl border border-[#E7ECEC] bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-7 flex items-start gap-4 rounded-xl bg-[#E8F8F6] p-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-xl">
                    🏪
                </div>

                <div>
                    <h3 class="font-bold text-[#087F83]">
                        Toko Mahasiswa Gradaxia
                    </h3>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">
                        Gunakan nama toko yang mudah dikenali. Kamu bisa mengubah deskripsi toko nantinya.
                    </p>
                </div>
            </div>

            <form action="{{ route('account.store.store') }}" method="POST">
                @csrf

                <div class="space-y-6">

                    <div>
                        <label for="store_name" class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Nama Toko
                        </label>

                        <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}"
                            placeholder="Contoh: Rangga Tech Store" required maxlength="255"
                            class="w-full rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm outline-none transition placeholder:text-gray-400 focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/10">

                        @error('store_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-400">
                            Minimal 3 karakter dan maksimal 255 karakter.
                        </p>
                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-[#182B30]">
                            Deskripsi Toko
                            <span class="font-normal text-gray-400">(Opsional)</span>
                        </label>

                        <textarea id="description" name="description" rows="5" maxlength="2000"
                            placeholder="Ceritakan produk atau jasa yang akan kamu tawarkan..."
                            class="w-full resize-none rounded-xl border border-[#E7ECEC] px-4 py-3 text-sm outline-none transition placeholder:text-gray-400 focus:border-[#08BDB5] focus:ring-4 focus:ring-[#08BDB5]/10">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="border-t border-[#E7ECEC] pt-6">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" id="agreement" required
                                class="mt-1 h-4 w-4 rounded border-gray-300 accent-[#087F83]">

                            <label for="agreement" class="text-sm leading-relaxed text-gray-600">
                                Saya menyetujui untuk menggunakan Gradaxia secara bertanggung jawab dan mengikuti ketentuan
                                marketplace mahasiswa.
                            </label>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-[#087F83] px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#06696D] focus:outline-none focus:ring-4 focus:ring-[#087F83]/20">
                        Buat Toko Sekarang →
                    </button>

                </div>
            </form>
        </div>

    </div>
@endsection