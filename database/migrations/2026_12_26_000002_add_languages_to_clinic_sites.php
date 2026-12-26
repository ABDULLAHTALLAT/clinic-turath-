<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clinic_sites', fn (Blueprint $t) => $t->string('languages')->default('ar'));
    }

    public function down(): void
    {
        Schema::table('clinic_sites', fn (Blueprint $t) => $t->dropColumn('languages'));
    }
};
