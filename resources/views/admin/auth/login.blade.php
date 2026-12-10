<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $brandColor = $settings['brand_color'] ?? '#0765e9';
        $brandDark = \App\Models\SiteSetting::darkenHex($brandColor, 0.16);
        $brandName = $settings['brand_name'] ?? 'VBM Tech Indonesia';
    @endphp
    <title>Login Admin - {{ $brandName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: { brand: { DEFAULT: '{{ $brandColor }}', dark: '{{ $brandDark }}' } }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-7">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-brand text-white flex items-center justify-center text-2xl font-extrabold shadow-lg shadow-brand/30 mb-3">
                {{ strtoupper(substr($brandName, 0, 1)) }}
            </div>
            <h1 class="text-2xl font-extrabold text-gray-900">{{ $brandName }}</h1>
            <p class="text-sm text-gray-500 mt-1">Masuk untuk mengelola produk &amp; konten landing page</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-7 sm:p-8">
            @if(session('success'))
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Admin</label>
                    <input type="email" id="email" name="email" value="{{ old('email', 'admin@vbm.test') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand focus:ring-brand">
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-brand hover:bg-brand-dark text-white font-bold shadow-lg shadow-brand/25 transition-all">
                    Masuk ke Admin Panel
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            <a href="{{ route('landing.home') }}" class="hover:text-brand font-medium">&larr; Kembali ke Website</a>
        </p>
    </div>
</body>
</html>
