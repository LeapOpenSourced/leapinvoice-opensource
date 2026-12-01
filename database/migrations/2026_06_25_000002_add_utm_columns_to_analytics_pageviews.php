<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('analytics_pageviews', function (Blueprint $table) {
            if (! Schema::hasColumn('analytics_pageviews', 'utm_source')) {
                $table->string('utm_source', 100)->nullable()->index()->after('funnel_stage');
            }
            if (! Schema::hasColumn('analytics_pageviews', 'utm_medium')) {
                $table->string('utm_medium', 100)->nullable()->index()->after('utm_source');
            }
            if (! Schema::hasColumn('analytics_pageviews', 'utm_campaign')) {
                $table->string('utm_campaign', 100)->nullable()->index()->after('utm_medium');
            }
            if (! Schema::hasColumn('analytics_pageviews', 'utm_content')) {
                $table->string('utm_content', 100)->nullable()->after('utm_campaign');
            }
            if (! Schema::hasColumn('analytics_pageviews', 'utm_term')) {
                $table->string('utm_term', 100)->nullable()->after('utm_content');
            }
        });
    }

    public function down(): void
    {
        Schema::table('analytics_pageviews', function (Blueprint $table) {
            $table->dropColumn(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term']);
        });
    }
};
