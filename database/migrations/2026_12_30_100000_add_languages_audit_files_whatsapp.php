<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('locale', 2)->default('ar'));
        Schema::table('patients', function (Blueprint $t) {
            $t->string('upload_token', 64)->nullable()->unique();
            $t->timestamp('upload_expires_at')->nullable();
            $t->boolean('whatsapp_opt_out')->default(false);
        });
        Schema::table('appointments', function (Blueprint $t) {
            $t->string('wa_status')->nullable();
            $t->timestamp('reminded_at')->nullable();
        });
        Schema::create('patient_files', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('clinic_id')->index();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->string('kind', 10);
            $t->string('original_name');
            $t->string('path');
            $t->unsignedInteger('size');
            $t->unsignedBigInteger('uploaded_by')->nullable(); // فارغ = المريض
            $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('clinic_id')->index();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('user_name')->nullable();
            $t->string('action', 20);
            $t->string('subject', 40);
            $t->unsignedBigInteger('subject_id')->nullable();
            $t->string('label')->nullable();
            $t->text('fields')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamp('created_at')->nullable()->index();
        });
    }
};
