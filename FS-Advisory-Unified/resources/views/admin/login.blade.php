<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | FS Advisory Executive Admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS / App Asset -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-cinzel { font-family: 'Cinzel', serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F6F2] text-[#1C1B1A] font-inter min-h-screen flex items-center justify-center p-4 sm:p-6 antialiased">

    <div class="w-full max-w-md">
        <!-- Brand Crest & Header -->
        <div class="text-center mb-8">
            <div class="inline-flex w-16 h-16 rounded-2xl bg-gradient-to-br from-[#FAF5EC] to-[#EFE3CF] border border-[#DFCBB2] items-center justify-center shadow-sm mb-4">
                <img src="{{ asset('favicon.svg') }}" alt="FS Logo" class="h-9 w-auto">
            </div>
            <h1 class="font-cinzel text-xl font-bold tracking-[0.2em] text-[#1C1B1A]">FS ADVISORY</h1>
            <div class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full bg-[#FAF5EC] border border-[#E8DCC9] text-[#9E7B3B] text-[10px] font-semibold tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-[#BFA16A]"></span>
                Executive CMS Portal
            </div>
        </div>

        <!-- Login Card (Pure Luxury Light) -->
        <div class="bg-white border border-[#E8E4DC] rounded-[12px] p-8 shadow-[0_8px_30px_rgba(0,0,0,0.04)]">
            
            <div class="mb-6">
                <h2 class="text-base font-semibold text-[#1C1B1A]">Sign In to Management Console</h2>
                <p class="text-xs text-[#6F6B64] mt-0.5 font-light">Access your website sections, service offerings, and client leads.</p>
            </div>

            <!-- Flash Error -->
            @if (isset($errors) && $errors->any())
                <div class="mb-5 p-3.5 rounded-[8px] bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('info'))
                <div class="mb-5 p-3.5 rounded-[8px] bg-blue-50 border border-blue-200 text-blue-700 text-xs">
                    {{ session('info') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Admin Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email', 'admin@fsadvisory.ae') }}" 
                        required 
                        autofocus
                        placeholder="admin@fsadvisory.ae"
                        class="w-full px-4 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm text-[#1C1B1A] placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#BFA16A] transition"
                    />
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider">Password</label>
                    </div>
                    <input 
                        type="password" 
                        name="password" 
                        required
                        placeholder="••••••••"
                        class="w-full px-4 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm text-[#1C1B1A] placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#BFA16A] transition"
                    />
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#BFA16A] focus:ring-[#BFA16A]">
                        <span class="text-xs text-[#6F6B64]">Remember this device</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full py-3 rounded-[8px] text-white text-xs font-semibold tracking-wider uppercase shadow-sm hover:shadow-md transition duration-300 cursor-pointer"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
                    >
                        Sign In to Console
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-[#E8E4DC] text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs text-[#8C877F] hover:text-[#1C1B1A] transition font-medium">
                    <span>&larr; Back to live website</span>
                </a>
            </div>
        </div>

        <div class="text-center mt-6 text-[11px] text-gray-500 font-light">
            FS Real Estate Advisory &bull; Pure SSR Architecture
        </div>
    </div>

</body>
</html>
