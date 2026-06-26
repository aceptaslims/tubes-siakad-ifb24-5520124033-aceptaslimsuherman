<x-guest-layout>
    <style>
        :root {
            --primary-glow: #0ea5e9;
            --bg-deep: #020617;
        }

        /* Atmosfer Halaman */
        body {
            background: radial-gradient(circle at top right, #1e1b4b, var(--bg-deep)) !important;
            color: #f8fafc;
        }

        /* Container Card Glass */
        .min-h-screen > div:first-child {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5) !important;
            padding: 2.5rem !important;
        }

        /* Input Field */
        input {
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 10px !important;
        }

        input:focus {
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2) !important;
        }

        /* Tombol Aksi */
        button {
            background: linear-gradient(135deg, #0284c7, #38bdf8) !important;
            border: none !important;
            border-radius: 10px !important;
            padding: 0.75rem 1.5rem !important;
            transition: all 0.3s ease !important;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4);
        }

        label {
            color: #94a3b8 !important;
        }
    </style>

    <div class="mb-6">
        <h2 class="text-xl font-bold text-white mb-2">Pemulihan Kredensial</h2>
        <p class="text-sm" style="color: #94a3b8;">Silakan tentukan kata sandi baru untuk mengamankan kembali akses Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Kata Sandi Baru')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button>
                {{ __('Perbarui Kata Sandi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>