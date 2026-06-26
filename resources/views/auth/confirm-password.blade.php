<x-guest-layout>
    <style>
        :root {
            --primary-glow: #0ea5e9;
            --bg-deep: #020617;
        }

        /* Mengubah latar belakang halaman guest */
        body {
            background: radial-gradient(circle at center, #1e1b4b, var(--bg-deep)) !important;
            color: #f8fafc;
        }

        /* Mengubah container/card glassmorphism */
        .min-h-screen > div:first-child {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5) !important;
            padding: 2rem;
        }

        /* Teks Instruksi */
        .text-gray-600 {
            color: #94a3b8 !important;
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

        /* Tombol Konfirmasi */
        button {
            background: linear-gradient(135deg, #0284c7, #38bdf8) !important;
            border: none !important;
            border-radius: 10px !important;
            transition: all 0.3s ease !important;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4);
        }
    </style>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Area ini memerlukan otorisasi. Silakan konfirmasi kata sandi Anda untuk melanjutkan sesi.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" style="color: #94a3b8;" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Konfirmasi Akses') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>