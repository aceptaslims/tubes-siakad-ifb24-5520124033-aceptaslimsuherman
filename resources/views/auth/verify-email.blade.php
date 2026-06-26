<x-guest-layout>
    <style>
        :root {
            --primary-glow: #0ea5e9;
            --bg-deep: #020617;
        }

        body {
            background: radial-gradient(circle at center, #1e1b4b, var(--bg-deep)) !important;
            color: #f8fafc;
        }

        .min-h-screen > div:first-child {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 24px !important;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5) !important;
            padding: 2.5rem !important;
        }

        /* Pesan Instruksi */
        .text-gray-600 { color: #94a3b8 !important; }

        /* Tombol Utama (Resend) */
        button[type="submit"] {
            background: linear-gradient(135deg, #0284c7, #38bdf8) !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 0.75rem 1.5rem !important;
            transition: all 0.3s ease !important;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(56, 189, 248, 0.4);
        }

        /* Tombol Logout (Sekunder) */
        .underline {
            color: #94a3b8 !important;
            transition: 0.3s;
        }
        .underline:hover { color: #f8fafc !important; }

        /* Notifikasi Sukses */
        .text-green-600 { color: #34d399 !important; }
    </style>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Terima kasih telah mendaftar! Sebelum melanjutkan, mohon verifikasi alamat email Anda melalui tautan yang telah kami kirimkan. Jika Anda tidak menerima email tersebut, kami dengan senang hati akan mengirimkan ulang.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda gunakan saat mendaftar.') }}
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <div>
                <x-primary-button>
                    {{ __('Kirim Ulang Email Verifikasi') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-sm hover:text-white rounded-md focus:outline-none">
                {{ __('Keluar') }}
            </button>
        </form>
    </div>
</x-guest-layout>