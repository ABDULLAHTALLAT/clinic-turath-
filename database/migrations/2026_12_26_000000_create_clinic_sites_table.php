<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_sites', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('phone')->nullable();
            $t->string('address')->nullable();
            $t->string('specialty');
            $t->string('layout');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_sites');
    }
};
