<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">تنظیمات</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">مدیریت اطلاعات شخصی، فضای کاری و ترجیحات.</p>
    </div>

    <!-- تب‌ها -->
    <div class="flex flex-wrap gap-2 mb-8 bg-white/50 dark:bg-white/5 p-1.5 rounded-2xl w-fit border border-white/50 dark:border-white/10 backdrop-blur-md shadow-sm">
        <button wire:click="$set('activeTab', 'profile')" class="px-5 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $activeTab === 'profile' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">پروفایل</button>
        <!-- <button wire:click="$set('activeTab', 'preferences')" class="px-5 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $activeTab === 'preferences' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">ظاهر و ترجیحات</button> -->
        <button wire:click="$set('activeTab', 'notifications')" class="px-5 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $activeTab === 'notifications' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">اعلان‌ها</button>
        <button wire:click="$set('activeTab', 'workspace')" class="px-5 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $activeTab === 'workspace' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">فضای کاری</button>
        <button wire:click="$set('activeTab', 'security')" class="px-5 py-2 text-sm font-medium rounded-xl transition-all duration-300 {{ $activeTab === 'security' ? 'bg-white dark:bg-white/10 text-gray-900 dark:text-white shadow-sm scale-105' : 'text-gray-500 hover:text-gray-800 dark:hover:text-gray-200' }}">امنیت</button>
    </div>

    <!-- محتوای تب‌ها -->
    <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm p-6 md:p-8">
        
        <!-- ۱. تب پروفایل -->
        <div x-show="$wire.activeTab === 'profile'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            @if (session()->has('profile_success'))
                <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6">{{ session('profile_success') }}</div>
            @endif
            <form wire:submit.prevent="updateProfile" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">نام و نام خانوادگی</label>
                        <input type="text" wire:model="name" class="w-full bg-gray-50/50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none">
                        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">آدرس ایمیل</label>
                        <input type="email" wire:model="email" class="w-full bg-gray-50/50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none">
                        @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30">ذخیره تغییرات</button>
                </div>
            </form>
        </div>

        <!-- ۳. تب اعلان‌ها -->
        <div x-show="$wire.activeTab === 'notifications'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            @if (session()->has('notifications_success'))
                <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6">{{ session('notifications_success') }}</div>
            @endif
            <form wire:submit.prevent="updateNotifications" class="space-y-6 max-w-2xl">
                <div class="flex items-center justify-between p-4 border border-gray-100 dark:border-white/5 rounded-2xl">
                    <div>
                        <p class="font-bold text-sm text-gray-800 dark:text-gray-200">ایمیل‌های یادآوری</p>
                        <p class="text-xs text-gray-500 mt-1">دریافت ایمیل برای یادآوری وظایف و مرورها</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="email_notifications" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between p-4 border border-gray-100 dark:border-white/5 rounded-2xl">
                    <div>
                        <p class="font-bold text-sm text-gray-800 dark:text-gray-200">هشدار قطع زنجیره (Streak)</p>
                        <p class="text-xs text-gray-500 mt-1">اگر در حال از دست دادن زنجیره عادت هستید مطلع شوید</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="streak_reminders" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30">ذخیره اعلان‌ها</button>
                </div>
            </form>
        </div>

        <!-- ۴. تب فضای کاری -->
        <div x-show="$wire.activeTab === 'workspace'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            @if (session()->has('workspace_success'))
                <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6">{{ session('workspace_success') }}</div>
            @endif
            <form wire:submit.prevent="updateWorkspace" class="space-y-6 max-w-lg">
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">نام فضای کاری</label>
                    <input type="text" wire:model="workspaceName" class="w-full bg-gray-50/50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none">
                </div>
                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30">ذخیره</button>
                </div>
            </form>
        </div>

        <!-- ۵. تب امنیت و حذف حساب -->
        <div x-show="$wire.activeTab === 'security'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            @if (session()->has('password_success'))
                <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-4 rounded-2xl mb-6">{{ session('password_success') }}</div>
            @endif
            
            <form wire:submit.prevent="updatePassword" class="space-y-6 max-w-lg mb-12">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">تغییر رمز عبور</h3>
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">رمز عبور فعلی</label>
                    <input type="password" wire:model="current_password" class="w-full bg-gray-50/50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none">
                    @error('current_password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">رمز عبور جدید</label>
                    <input type="password" wire:model="new_password" class="w-full bg-gray-50/50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none">
                    @error('new_password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">تکرار رمز عبور جدید</label>
                    <input type="password" wire:model="new_password_confirmation" class="w-full bg-gray-50/50 dark:bg-black/20 border border-gray-200 dark:border-white/10 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/50 dark:text-white outline-none">
                </div>
                <div class="flex justify-end pt-2">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30">تغییر رمز</button>
                </div>
            </form>

            <!-- منطقه خطر (Danger Zone) -->
            <div class="border-t border-red-100 dark:border-red-900/30 pt-8">
                <h3 class="text-lg font-bold text-red-600 dark:text-red-400 mb-4">حذف حساب کاربری</h3>
                <p class="text-sm text-gray-500 mb-4">با حذف حساب، تمام اطلاعات اهداف، عادت‌ها و مرورهای شما برای همیشه پاک می‌شود. این عمل قابل بازگشت نیست.</p>
                
                <form wire:submit.prevent="deleteAccount" class="max-w-md space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">برای تایید، رمز عبور خود را وارد کنید</label>
                        <input type="password" wire:model="delete_password" class="w-full bg-red-50/50 dark:bg-red-900/10 border border-red-200 dark:border-red-900/30 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500/50 dark:text-white outline-none">
                        @error('delete_password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-red-500/30 w-full">حذف دائمی حساب</button>
                </form>
            </div>
        </div>

    </div>
</div>