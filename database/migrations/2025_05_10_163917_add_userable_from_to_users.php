<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('userable_from_type')->nullable()->after('business_id');
            $table->unsignedBigInteger('userable_from_id')->nullable()->after('userable_from_type');
            $table->index(['userable_from_type', 'userable_from_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['userable_from_type', 'userable_from_id']);
            $table->dropColumn('userable_from_type');
            $table->dropColumn('userable_from_id');
        });
    }
};
