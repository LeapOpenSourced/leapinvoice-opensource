<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vat_reports', function (Blueprint $table) {

            // drop foreign key first
            $table->dropForeign(['user_id']);

            // drop old unique index
            $table->dropUnique('vat_reports_user_id_year_quarter_unique');

            // create new unique index
            $table->unique(['user_id', 'year', 'quarter', 'date_reported']);

            // recreate foreign key
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vat_reports', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique('vat_reports_user_id_year_quarter_date_reported_unique');

            $table->unique(['user_id', 'year', 'quarter']);

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};
