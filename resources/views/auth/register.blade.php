<!DOCTYPE html>
<html lang="fa" dir="rtl" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت‌نام در GROW</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f3f4f6] text-gray-900 dark:bg-[#0b0f19] dark:text-gray-100 transition-colors duration-500 min-h-screen flex items-center justify-center relative overflow-hidden py-10">
    
    <!-- توپ‌های شناور پس‌زمینه -->
    <div class="absolute top-0 -right-20 w-[600px] h-[600px] bg-indigo-500/30 dark:bg-indigo-600/20 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-[100px] opacity-70 animate-blob pointer-events-none"></div>
    <div class="absolute top-0 -left-20 w-[500px] h-[500px] bg-purple-500/30 dark:bg-purple-600/20 rounded-full mix-blend-multiply dark:mix-blend-screen filter blur-[100px] opacity-70 animate-blob animation-delay-2000 pointer-events-none"></div>

    <div class="w-full max-w-md p-8 bg-white/60 dark:bg-[#151b2b]/70 backdrop-blur-2xl rounded-3xl border border-white/60 dark:border-white/10 shadow-[0_8px_30px_rgb(0,0,0,0.08)] relative z-10">
        
        <!-- دکمه بازگشت -->
        <a href="{{ route('login') }}" class="absolute top-6 left-6 text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors bg-white/50 dark:bg-black/20 p-2 rounded-full" title="بازگشت به ورود">
            <svg class="w-5 h-5 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
        </a>

        <div class="text-center mb-8 flex flex-col items-center mt-4">
            <div class="relative w-20 h-20 mb-4">
                <div class="absolute inset-0 bg-purple-500 rounded-2xl blur-md opacity-40 animate-pulse"></div>
                <div class="relative bg-white dark:bg-gray-800 w-full h-full rounded-2xl flex items-center justify-center border border-white/50 dark:border-white/10 shadow-inner">
                    <img src="{{ asset('images/logo.png') }}" alt="GROW" class="w-12 h-12 object-contain" onerror="this.src='https://ui-avatars.com/api/?name=G&background=6366f1&color=fff&rounded=true'">
                </div>
            </div>
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">ساخت حساب جدید</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">اولین قدم برای رشد را همین امروز بردارید.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 p-3 rounded-xl mb-4 text-sm animate-shake border border-red-100 dark:border-red-900/30">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">نام و نام خانوادگی</label>
                <div class="relative">
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-white/50 dark:bg-black/20 border border-white/50 dark:border-white/10 rounded-xl pr-10 pl-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all placeholder-gray-400" placeholder="مثلاً: علی رضایی">
                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">ایمیل</label>
                <div class="relative">
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-white/50 dark:bg-black/20 border border-white/50 dark:border-white/10 rounded-xl pr-10 pl-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all placeholder-gray-400" placeholder="you@example.com">
                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">رمز عبور</label>
                <div class="relative">
                    <input type="password" name="password" required class="w-full bg-white/50 dark:bg-black/20 border border-white/50 dark:border-white/10 rounded-xl pr-10 pl-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all placeholder-gray-400" placeholder="حداقل ۸ کاراکتر">
                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">تکرار رمز عبور</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" required class="w-full bg-white/50 dark:bg-black/20 border border-white/50 dark:border-white/10 rounded-xl pr-10 pl-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all placeholder-gray-400" placeholder="رمز عبور را دوباره وارد کنید">
                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>
            
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5 mt-4 flex items-center justify-center gap-2">
                <span>ثبت‌نام و ورود</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 dark:text-gray-400 mt-6">
            قبلاً ثبت‌نام کرده‌اید؟ 
            <a href="{{ route('login') }}" class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline">وارد شوید</a>
        </p>
    </div>
</body>
</html>