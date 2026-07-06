<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Modify users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('ktp_photo')->nullable()->after('password');
            $table->string('payment_proof')->nullable()->after('ktp_photo');
            // Change default of is_active to false
            $table->boolean('is_active')->default(false)->change();
        });

        // Ensure current admin is active
        DB::table('users')->where('role', 'admin')->update(['is_active' => true]);

        // 2. Modify savings_transactions table
        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->string('note')->nullable()->after('status');
        });

        // 3. Modify loans table
        Schema::table('loans', function (Blueprint $table) {
            $table->timestamp('shu_distributed_at')->nullable()->after('rejection_note');
        });

        // 4. Modify installments table
        Schema::table('installments', function (Blueprint $table) {
            $table->timestamp('shu_distributed_at')->nullable()->after('paid_at');
        });

        // 5. Create shu_settings table
        Schema::create('shu_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->decimal('value', 5, 2);
            $table->timestamps();
        });

        // Seed initial SHU settings
        DB::table('shu_settings')->insert([
            [
                'key' => 'gaji_karyawan_percent',
                'value' => 30.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'biaya_pendidikan_percent',
                'value' => 20.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'nasabah_percent',
                'value' => 50.00,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 6. Create shu_distributions table
        Schema::create('shu_distributions', function (Blueprint $table) {
            $table->id();
            $table->timestamp('distributed_at');
            $table->decimal('total_revenue', 15, 2);
            $table->decimal('gaji_karyawan_amount', 15, 2);
            $table->decimal('biaya_pendidikan_amount', 15, 2);
            $table->decimal('shu_nasabah_amount', 15, 2);
            $table->integer('members_count');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shu_distributions');
        Schema::dropIfExists('shu_settings');

        Schema::table('installments', function (Blueprint $table) {
            $table->dropColumn('shu_distributed_at');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('shu_distributed_at');
        });

        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->dropColumn('note');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->change();
            $table->dropColumn(['ktp_photo', 'payment_proof']);
        });
    }
};
