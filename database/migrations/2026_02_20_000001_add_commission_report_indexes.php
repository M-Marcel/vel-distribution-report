<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function ($table) {
            $table->index(['referred_by', 'enrolled_date'], 'idx_users_referred_enrolled');
        });

        Schema::table('user_category', function ($table) {
            $table->index(['user_id', 'category_id'], 'idx_user_category_composite');
        });
    }

    public function down(): void
    {
        Schema::table('users', function ($table) {
            $table->dropIndex('idx_users_referred_enrolled');
        });

        Schema::table('user_category', function ($table) {
            $table->dropIndex('idx_user_category_composite');
        });
    }
};
