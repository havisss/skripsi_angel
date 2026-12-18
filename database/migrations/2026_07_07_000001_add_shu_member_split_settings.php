<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        DB::table('shu_settings')->upsert(
            [
                [
                    'key' => 'jasa_simpanan_percent',
                    'value' => 60.00,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'key' => 'jasa_pinjaman_percent',
                    'value' => 40.00,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ],
            ['key'],
            ['value', 'updated_at']
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('shu_settings')
            ->whereIn('key', ['jasa_simpanan_percent', 'jasa_pinjaman_percent'])
            ->delete();
    }
};
