<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('clinic_site_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('phone');
            $t->date('date');
            $t->string('note', 500)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_bookings');
    }
};
