<?php

namespace App\Services;

use App\Models\File;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class QuotaService
{
    public function effectiveQuotaMb(User $user): int
    {
        // 1) Usuario
        if (!is_null($user->storage_quota_mb)) return (int) $user->storage_quota_mb;

        // 2) Grupo (primero que tenga cuota)
        $groupQuota = $user->groups()->whereNotNull('storage_quota_mb')->value('storage_quota_mb');
        if (!is_null($groupQuota)) return (int) $groupQuota;

        // 3) Global (settings o .env)
        $dbDefault = DB::table('settings')->where('key','default_quota_mb')->value('value');
        return (int) ($dbDefault ?? env('VAULTX_DEFAULT_QUOTA_MB', 10));
    }

    public function usedBytes(User $user): int
    {
        return (int) File::where('user_id', $user->id)->sum('size_bytes');
    }

    public function canStore(User $user, int $incomingBytes): bool
    {
        $quotaBytes = $this->effectiveQuotaMb($user) * 1024 * 1024;
        return ($this->usedBytes($user) + $incomingBytes) <= $quotaBytes;
    }
}
