<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('categories', 'industry_id')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            $foreignKeys = DB::select(
                'SELECT CONSTRAINT_NAME FROM information_schema.REFERENTIAL_CONSTRAINTS
                 WHERE CONSTRAINT_SCHEMA = ? AND TABLE_NAME = ?',
                [DB::getDatabaseName(), 'categories']
            );
            foreach ($foreignKeys as $foreignKey) {
                if (str_contains($foreignKey->CONSTRAINT_NAME, 'industry_id')) {
                    DB::statement('ALTER TABLE `categories` DROP FOREIGN KEY `'.$foreignKey->CONSTRAINT_NAME.'`');
                }
            }

            $indexes = DB::select('SHOW INDEX FROM `categories`');
            $oldUniqueIndexes = collect($indexes)->pluck('Key_name')->unique()->filter(
                fn ($name) => str_contains((string) $name, 'industry_id')
            );
            foreach ($oldUniqueIndexes as $indexName) {
                DB::statement('ALTER TABLE `categories` DROP INDEX `'.$indexName.'`');
            }
        } else {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('industry_id');
            });
        }

        if (DB::getDriverName() === 'mysql') {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('industry_id');
            });
        }
        Schema::table('categories', function (Blueprint $table) {
            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('industry_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }
};
