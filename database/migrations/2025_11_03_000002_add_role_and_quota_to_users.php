<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin','user'])->default('user')->after('password');
            // cuota en MB para el usuario (prioridad más alta); null => usa grupo o global
            $table->unsignedInteger('storage_quota_mb')->nullable()->after('role');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role','storage_quota_mb']);
        });
    }
};
