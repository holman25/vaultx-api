<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('forbidden_extensions', function (Blueprint $table) {
            $table->id();
            $table->string('ext', 16)->unique();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('forbidden_extensions');
    }
};
