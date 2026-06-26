<x-guest-layout>
    <style>
        :root {
            --primary-glow: #0ea5e9;
            --bg-deep: #020617;
        }

        /* Atmosfer Halaman */
        body {
            background: radial-gradient(circle at bottom left, #1e1b4b, var(--bg-deep)) !important;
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
            padding: 2.5rem;
        }

        /* Teks Deskripsi */
        .text-gray-600 {
            color: #94a3b8 !important;
            line-height: 1.6;
        }

        /* Input Field */
        input {
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 10px !important;
            padding: 0.75rem 1rem !important;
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

        /* Session Status (Notifikasi) */
        .alert-success, .text-green-600 {
            color: #34d399 !important;
        }
    </style>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Lupa kata sandi Anda? Tidak masalah. Masukkan alamat email Anda, dan kami akan mengirimkan tautan pemulihan agar Anda dapat mengatur ulang akses.') }}
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" style="color: #94a3b8;" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Kirim Tautan Pemulihan') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>