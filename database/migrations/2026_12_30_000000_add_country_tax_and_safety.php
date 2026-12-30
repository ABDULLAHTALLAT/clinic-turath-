<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('country', 2)->default('EG'));
        Schema::table('patients', fn (Blueprint $t) => $t->softDeletes());
        Schema::table('invoices', function (Blueprint $t) {
            $t->decimal('tax_rate', 5, 2)->default(0);
            $t->decimal('tax_amount', 12, 3)->default(0);
        });

        // الدينار الكويتي والبحريني بثلاث خانات
        Schema::table('invoices', function (Blueprint $t) {
            foreach (['subtotal', 'discount', 'total', 'paid'] as $c) {
                $t->decimal($c, 12, 3)->default(0)->change();
            }
        });
        Schema::table('invoice_items', fn (Blueprint $t) => $t->decimal('price', 12, 3)->default(0)->change());
        foreach (['doctors' => 'fee', 'appointments' => 'fee', 'inventory_items' => 'price'] as $table => $col) {
            Schema::table($table, fn (Blueprint $t) => $t->decimal($col, 12, 3)->default(0)->change());
        }

        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });
    }
};
