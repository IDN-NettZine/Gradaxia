<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gradexia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFA] flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-[#087F83]">
                Gradexia
            </h1>
            <p class="text-gray-500 mt-2">
                Marketplace khusus komunitas mahasiswa
            </p>
        </div>

        <h2 class="text-xl font-semibold text-gray-800 mb-2">
            Selamat Datang Kembali!
        </h2>

        <p class="text-sm text-gray-500 mb-6">
            Masuk ke akun Gradexia kamu.
        </p>

        @if (session('status'))
        <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-4 text-sm">
            {{ session('status') }}
        </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#08BDB5]"
                    placeholder="Masukkan email">

                @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#08BDB5]"
                    placeholder="Masukkan password">

                @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-gray-300">
                    Ingat saya
                </label>
            </div>

            <button
                type="submit"
                class="w-full bg-[#08BDB5] hover:bg-[#087F83] text-white font-semibold py-3 rounded-lg transition">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#087F83] font-semibold">
                Daftar sekarang
            </a>
        </p>

    </div>

</body>

</html>