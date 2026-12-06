<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserSettings extends Component
{
    public $activeTab = 'profile';

    // فیلدهای پروفایل
    public $name;
    public $email;
    public $language = 'fa';
    public $calendar = 'jalali';

    // فیلدهای رمز عبور
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    // فیلدهای فضای کاری
    public $workspaceName;

    // اعلان‌ها
    public $email_notifications = true;
    public $streak_reminders = true;

    // حذف حساب
    public $delete_password;

    public function mount()
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
        
        $workspace = $user->workspaces()->first();
        if ($workspace) {
            $this->workspaceName = $workspace->name;
        }
    }

    public function updateProfile()
    {
        $user = auth()->user();

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        session()->flash('profile_success', 'اطلاعات پروفایل با موفقیت به‌روزرسانی شد.');
    }

    public function updateNotifications()
    {
        // در آینده این مقادیر در دیتابیس ذخیره می‌شوند
        session()->flash('notifications_success', 'تنظیمات اعلان‌ها ذخیره شد.');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'رمز عبور فعلی اشتباه است.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        session()->flash('password_success', 'رمز عبور با موفقیت تغییر کرد.');
    }

    public function updateWorkspace()
    {
        $this->validate([
            'workspaceName' => 'required|string|max:255',
        ]);

        $workspace = auth()->user()->workspaces()->first();
        if ($workspace && in_array($workspace->pivot->role, ['owner', 'admin'], true)) {
            $workspace->update(['name' => $this->workspaceName]);
            session()->flash('workspace_success', 'نام فضای کاری به‌روزرسانی شد.');
        } else {
            abort(403, 'شما اجازه تغییر نام این فضای کاری را ندارید.');
        }
    }

    public function deleteAccount()
    {
        $this->validate([
            'delete_password' => 'required',
        ]);

        $user = auth()->user();

        if (!Hash::check($this->delete_password, $user->password)) {
            $this->addError('delete_password', 'رمز عبور اشتباه است.');
            return;
        }

        $ownsSharedWorkspace = $user->ownedWorkspaces()
            ->where('type', 'team')
            ->whereHas('members', fn ($query) => $query->where('user_id', '!=', $user->id))
            ->exists();

        if ($ownsSharedWorkspace) {
            $this->addError('delete_password', 'ابتدا مالکیت فضای کاری تیمی را منتقل کنید یا اعضای آن را تعیین تکلیف کنید.');
            return;
        }

        Auth::logout();
        $user->delete();

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }

    public function render()
    {
        return view('livewire.user-settings');
    }
}