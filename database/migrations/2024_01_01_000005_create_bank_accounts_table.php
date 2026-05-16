<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name');           // BCA, BRI, Mandiri, BNI, dll
            $table->string('account_number');      // No. rekening
            $table->string('account_name');        // Atas nama
            $table->string('logo')->nullable();    // Opsional: nama file logo
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed rekening default
        DB::table('bank_accounts')->insert([
            ['bank_name'=>'BCA',     'account_number'=>'1234567890','account_name'=>'TokoSaya Official','is_active'=>true,'sort_order'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['bank_name'=>'BRI',     'account_number'=>'0987654321','account_name'=>'TokoSaya Official','is_active'=>true,'sort_order'=>2,'created_at'=>now(),'updated_at'=>now()],
            ['bank_name'=>'Mandiri', 'account_number'=>'1122334455','account_name'=>'TokoSaya Official','is_active'=>true,'sort_order'=>3,'created_at'=>now(),'updated_at'=>now()],
            ['bank_name'=>'BNI',     'account_number'=>'9988776655','account_name'=>'TokoSaya Official','is_active'=>true,'sort_order'=>4,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
