<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->string('phone')->nullable()->change();
            $table->string('whatsapp')->nullable()->change();
            $table->string('email')->nullable()->change();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable()->change();
        });

        // Bersihkan kontak simulasi/placeholder yang sempat masuk pada instalasi awal.
        DB::table('village_profiles')
            ->where('phone', 'like', '%Simulasi%')
            ->orWhere('phone', 'like', '%5933-0000%')
            ->update(['phone' => null]);

        DB::table('village_profiles')
            ->where('whatsapp', '6281200000000')
            ->update(['whatsapp' => null]);

        DB::table('village_profiles')
            ->where('bumdes_whatsapp', '6281200000000')
            ->update(['bumdes_whatsapp' => null]);

        DB::table('village_profiles')
            ->where('email', 'sekretariat@margamulya.desa.id')
            ->update(['email' => null]);

        DB::table('products')
            ->where('whatsapp_number', '6281200000000')
            ->update(['whatsapp_number' => null]);

        DB::table('farmer_groups')
            ->where('whatsapp_number', '6281200000000')
            ->update(['whatsapp_number' => null]);
    }

    public function down(): void
    {
        // Pertahankan kolom nullable agar data terverifikasi maupun kosong tetap aman saat rollback.
    }
};
