<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Thêm cột views_count, mặc định là 0, đặt ngay sau cột status
            $table->unsignedInteger('views_count')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Xóa cột views_count nếu chạy rollback
            $table->dropColumn('views_count');
        });
    }
};
