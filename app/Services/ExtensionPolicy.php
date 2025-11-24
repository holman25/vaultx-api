<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ExtensionPolicy
{
    public function isForbidden(string $ext): bool
    {
        $ext = strtolower(ltrim($ext, '.'));
        return DB::table('forbidden_extensions')->where('ext', $ext)->exists();
    }
}
