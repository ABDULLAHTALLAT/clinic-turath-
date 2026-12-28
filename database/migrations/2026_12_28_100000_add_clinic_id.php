<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users','doctors','patients','appointments','medical_records','prescriptions','invoices','inventory_items','supply_requests','clinic_notifications','settings'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->unsignedBigInteger('clinic_id')->default(1)->index());
        }
        Schema::table('settings', function (Blueprint $t) {
            $t->dropUnique(['key']);
            $t->unique(['clinic_id', 'key']);
        });
        // حسابات الموقع القديمة تصبح عيادات مستقلة
        DB::table('users')->where('role', 'client')->update(['clinic_id' => DB::raw('id + 1000'), 'role' => 'admin']);
    }
};
