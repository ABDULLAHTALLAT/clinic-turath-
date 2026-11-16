<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('phone')->nullable();
            $t->string('password');
            $t->string('role')->default('receptionist');
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('doctors', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('specialty')->nullable();
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->decimal('fee', 10, 2)->default(0);
            $t->string('start_time')->default('09:00');
            $t->string('end_time')->default('17:00');
            $t->json('work_days')->nullable();
            $t->text('bio')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('patients', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('name')->index();
            $t->string('gender')->default('male');
            $t->string('birth_date')->nullable();
            $t->string('phone')->nullable()->index();
            $t->string('email')->nullable();
            $t->string('address')->nullable();
            $t->string('blood_type')->nullable();
            $t->string('emergency_contact')->nullable();
            $t->text('allergies')->nullable();
            $t->text('chronic_diseases')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('appointments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();
            $t->string('date')->index();
            $t->string('time');
            $t->string('type')->default('كشف');
            $t->string('status')->default('pending')->index();
            $t->decimal('fee', 10, 2)->default(0);
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->index(['doctor_id', 'date']);
        });

        Schema::create('medical_records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();
            $t->string('visit_date')->index();
            $t->text('complaint')->nullable();
            $t->text('diagnosis')->nullable();
            $t->text('treatment')->nullable();
            $t->text('notes')->nullable();
            $t->string('blood_pressure')->nullable();
            $t->string('heart_rate')->nullable();
            $t->string('temperature')->nullable();
            $t->string('weight')->nullable();
            $t->string('height')->nullable();
            $t->string('next_visit')->nullable();
            $t->timestamps();
        });

        Schema::create('prescriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('medical_record_id')->nullable()->constrained()->nullOnDelete();
            $t->string('date')->index();
            $t->text('diagnosis')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('prescription_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('prescription_id')->constrained()->cascadeOnDelete();
            $t->string('medicine');
            $t->string('dosage')->nullable();
            $t->string('frequency')->nullable();
            $t->string('duration')->nullable();
            $t->string('instructions')->nullable();
        });

        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->string('number')->unique();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $t->string('date')->index();
            $t->decimal('subtotal', 12, 2)->default(0);
            $t->decimal('discount', 12, 2)->default(0);
            $t->decimal('total', 12, 2)->default(0);
            $t->decimal('paid', 12, 2)->default(0);
            $t->string('status')->default('unpaid')->index();
            $t->string('method')->default('cash');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('invoice_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $t->string('description');
            $t->unsignedInteger('qty')->default(1);
            $t->decimal('price', 12, 2)->default(0);
        });

        Schema::create('inventory_items', function (Blueprint $t) {
            $t->id();
            $t->string('name')->index();
            $t->string('category')->nullable();
            $t->string('unit')->default('قطعة');
            $t->integer('quantity')->default(0);
            $t->integer('min_quantity')->default(5);
            $t->decimal('price', 10, 2)->default(0);
            $t->string('supplier')->nullable();
            $t->timestamps();
        });

        Schema::create('supply_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('inventory_item_id')->nullable()->constrained()->nullOnDelete();
            $t->string('item_name');
            $t->unsignedInteger('quantity')->default(1);
            $t->string('status')->default('pending')->index();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('clinic_notifications', function (Blueprint $t) {
            $t->id();
            $t->string('type')->default('info');
            $t->string('title');
            $t->string('body')->nullable();
            $t->string('url')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'clinic_notifications', 'supply_requests', 'inventory_items', 'invoice_items', 'invoices', 'prescription_items', 'prescriptions', 'medical_records', 'appointments', 'patients', 'doctors', 'users'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
