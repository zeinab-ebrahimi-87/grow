<!DOCTYPE html>
<html lang="fa" dir="rtl" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تنظیم رمز عبور جدید - GROW</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f3f4f6] text-gray-900 dark:bg-[#0b0f19] dark:text-gray-100 transition-colors duration-500 min-h-screen flex items-center justify-center relative overflow-hidden">
    
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-500/20 rounded-full blur-[120px] -mr-40 -mt-40 pointer-events-none"></div>

    <div class="w-full max-w-md p-8 bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-2xl rounded-3xl border border-white/60 dark:border-white/5 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative z-10">
        
        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">رمز عبور جدید</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">یک رمز عبور قوی برای خود انتخاب کنید.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 p-3 rounded-xl mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ایمیل</label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" required readonly class="w-full bg-gray-100 dark:bg-gray-800 border border-white/50 dark:border-white/10 rounded-xl px-4 py-3 text-sm dark:text-gray-400 outline-none cursor-not-allowed">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">رمز عبور جدید</label>
                <input type="password" name="password" required class="w-full bg-white/50 dark:bg-black/20 border border-white/50 dark:border-white/10 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all" placeholder="حداقل ۸ کاراکتر">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">تکرار رمز عبور جدید</label>
                <input type="password" name="password_confirmation" required class="w-full bg-white/50 dark:bg-black/20 border border-white/50 dark:border-white/10 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none transition-all" placeholder="رمز را دوباره وارد کنید">
            </div>
            
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-indigo-500/30 mt-4">
                تغییر رمز عبور
            </button>
        </form>
    </div>
</body>
</html>