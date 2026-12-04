<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('unit_list')) {
            Schema::create('unit_list', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name')->unique();
                $table->tinyInteger('status')->default(1);
                $table->timestamp('date_created')->useCurrent();
                $table->timestamp('date_updated')->useCurrent()->useCurrentOnUpdate();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_list');
    }
};
