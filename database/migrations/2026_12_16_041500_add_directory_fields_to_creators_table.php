<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('creators', function (Blueprint $table) {
            // Nullable so the original ID-only rows, if any, remain intact.
            $table->string('name')->nullable();
            $table->string('platform', 50)->nullable();
            $table->string('username', 191)->nullable();
            $table->text('link')->nullable();
            $table->unsignedBigInteger('followers')->nullable();
            $table->date('input_date')->nullable();
            $table->date('birth')->nullable();
            $table->unsignedSmallInteger('age')->nullable();
            $table->decimal('engagement_rate', 8, 3)->nullable();
            foreach (['gender', 'location', 'category', 'cat1_main', 'cat1_sub', 'cat2_main', 'cat2_sub', 'cp', 'phone', 'source', 'relation', 'relation_id'] as $field) {
                $table->string($field)->nullable();
            }
            $table->text('note')->nullable();
            $table->text('rate_note')->nullable();
            $table->json('ratecard')->nullable();
            $table->unique(['platform', 'username'], 'creators_platform_username_unique');
        });
    }

    public function down(): void
    {
        Schema::table('creators', function (Blueprint $table) {
            $table->dropUnique('creators_platform_username_unique');
            $table->dropColumn(['name', 'platform', 'username', 'link', 'followers', 'input_date', 'birth', 'age', 'engagement_rate', 'gender', 'location', 'category', 'cat1_main', 'cat1_sub', 'cat2_main', 'cat2_sub', 'cp', 'phone', 'source', 'relation', 'relation_id', 'note', 'rate_note', 'ratecard']);
        });
    }
};
