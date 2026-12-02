<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_students', function (Blueprint $table): void {
            $table->string('no_kk', 32)->nullable()->after('nama_lengkap')->index();
        });

        Schema::table('ticket_orders', function (Blueprint $table): void {
            $table->unsignedInteger('parent_tickets_qty')->default(2)->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('school_students', function (Blueprint $table): void {
            $table->dropIndex(['no_kk']);
            $table->dropColumn('no_kk');
        });

        Schema::table('ticket_orders', function (Blueprint $table): void {
            $table->dropColumn('parent_tickets_qty');
        });
    }
};
