<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            $table->foreignId('owner_department_id')
                ->nullable()
                ->constrained('departments')
                ->onDelete('set null')
                ->after('department_id');
        });
    }

    public function down(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            $table->dropForeign(['owner_department_id']);
            $table->dropColumn('owner_department_id');
        });
    }
};
