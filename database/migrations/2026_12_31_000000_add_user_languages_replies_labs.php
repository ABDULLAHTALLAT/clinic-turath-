<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // اللغتان اللتان اختارهما المستخدم
        Schema::table('users', fn (Blueprint $t) => $t->json('languages')->nullable());
        Schema::table('contact_messages', fn (Blueprint $t) => $t->timestamp('replied_at')->nullable());
        Schema::create('labs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('clinic_id')->index();
            $t->string('name', 100);
            $t->string('token', 64)->unique();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
        Schema::table('patient_files', fn (Blueprint $t) => $t->unsignedBigInteger('lab_id')->nullable());
    }

    public function down(): void
    {
        Schema::table('patient_files', fn (Blueprint $t) => $t->dropColumn('lab_id'));
        Schema::dropIfExists('labs');
        Schema::table('contact_messages', fn (Blueprint $t) => $t->dropColumn('replied_at'));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('languages'));
    }
};
