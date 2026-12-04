<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('item_list') && !Schema::hasColumn('item_list', 'unit')) {
            Schema::table('item_list', function (Blueprint $table) {
                $table->string('unit', 100)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('item_list') && Schema::hasColumn('item_list', 'unit')) {
            Schema::table('item_list', function (Blueprint $table) {
                $table->dropColumn('unit');
            });
        }
    }
};
