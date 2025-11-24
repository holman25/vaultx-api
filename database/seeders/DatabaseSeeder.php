<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ajuste global: 10 MB por defecto
        DB::table('settings')->updateOrInsert(
            ['key' => 'default_quota_mb'],
            ['value' => '10', 'updated_at' => now(), 'created_at' => now()]
        );

        // Extensiones prohibidas por defecto
        $blocked = ['exe','bat','js','php','sh'];
        foreach ($blocked as $ext) {
            DB::table('forbidden_extensions')->updateOrInsert(
                ['ext' => $ext],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // Grupo demo
        $groupId = DB::table('groups')->insertGetId([
            'name' => 'Developers',
            'storage_quota_mb' => 50, // ejemplo
            'created_at' => now(), 'updated_at' => now()
        ]);

        // Usuario admin
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@vaultx.test'],
            [
                'name' => 'Admin Vaultx',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'storage_quota_mb' => null,
            ]
        );

        // Usuario normal
        $user = User::query()->updateOrCreate(
            ['email' => 'user@vaultx.test'],
            [
                'name' => 'Usuario Demo',
                'password' => Hash::make('password'),
                'role' => 'user',
                'storage_quota_mb' => null, // hereda del grupo (50) o global (10)
            ]
        );

        // Pivot
        DB::table('group_user')->updateOrInsert(
            ['group_id' => $groupId, 'user_id' => $user->id],
            []
        );
    }
}
