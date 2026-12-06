<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use Illuminate\Support\Str;

class UserObserver
{
    public function created(User $user): void
    {
        // ساخت خودکار فضای کاری شخصی
        $workspace = Workspace::create([
            'name' => $user->name . ' (Personal)',
            'slug' => Str::slug($user->name) . '-' . Str::random(6),
            'type' => 'personal',
            'owner_id' => $user->id,
        ]);

        // اختصاص نقش Owner
        WorkspaceMember::create([
            'workspace_id' => $workspace->id,
            'user_id' => $user->id,
            'role' => 'owner',
        ]);
    }
}