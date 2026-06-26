<x-guest-layout>
    <style>
        :root { --primary-glow: #0ea5e9; --bg-deep: #020617; }
        body { background: radial-gradient(circle at center, #1e1b4b, var(--bg-deep)) !important; color: #f8fafc; min-height: 100vh; }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            border-radius: 24px !important;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5) !important;
            padding: 2.5rem !important;
        }

        input { background: rgba(0, 0, 0, 0.3) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; color: white !important; border-radius: 12px !important; width: 100%; padding: 0.75rem 1rem; }
        input:focus { border-color: #38bdf8 !important; outline: none; box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2) !important; }
        button { background: linear-gradient(135deg, #0284c7, #38bdf8) !important; border: none !important; border-radius: 12px !important; width: 100%; padding: 0.75rem; color: white; font-weight: bold; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(56, 189, 248, 0.4); }
        label { color: #94a3b8 !important; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; display: block; }
    </style>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="w-full sm:max-w-md mt-6 glass-card">
            
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4 text-[#38bdf8]">
                    <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12V11.752a4.5 4.5 0 00-1.301 3.032 1 1 0 001.683.689l1.456-1.455a4.5 4.5 0 005.462 0l1.456 1.455a1 1 0 001.683-.689 4.5 4.5 0 00-1.301-3.032V10.12l1.69-.723a1 1 0 000-1.838l-1.432-.614-2.122.909a3 3 0 01-2.364 0l-2.122-.909-1.432.614a1 1 0 000 1.838z"></path></svg>
                </div>
                <h1 class="text-3xl font-bold text-white">SIAKAD IFB</h1>
                <p class="text-sm" style="color: #94a3b8;">Inisialisasi Akun Mahasiswa</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-4">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" :value="old('name')" required placeholder="Nama Anda">
                </div>
                <div class="mb-4">
                    <label>NPM</label>
                    <input type="text" name="npm" :value="old('npm')" required placeholder="NPM Anda">
                </div>
                <div class="mb-4">
                    <label>Email</label>
                    <input type="email" name="email" :value="old('email')" required placeholder="email@example.com">
                </div>
                <div class="mb-6">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit">DAFTAR AKUN</button>
            </form>

        </div>
    </div>
</x-guest-layout>