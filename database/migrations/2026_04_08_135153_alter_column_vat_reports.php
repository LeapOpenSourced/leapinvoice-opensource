<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        DB::table('vat_reports')
            ->whereNull('date_reported')
            ->update([
                'date_reported' => DB::raw('created_at'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        DB::table('vat_reports')
            ->whereColumn('date_reported', 'created_at')
            ->update([
                'date_reported' => null,
            ]);
    }
};
