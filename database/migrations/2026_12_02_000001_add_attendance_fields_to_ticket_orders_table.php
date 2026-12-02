<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_orders', function (Blueprint $table): void {
            $table->foreignId('student_id')->nullable()->after('order_code')->constrained('school_students')->nullOnDelete();
            $table->boolean('is_attending')->default(true)->after('buyer_phone');
            $table->unsignedInteger('upgrade_vip_qty')->default(0)->after('category');
            $table->unsignedInteger('extra_reguler_qty')->default(0)->after('upgrade_vip_qty');
            $table->unsignedInteger('extra_vip_qty')->default(0)->after('extra_reguler_qty');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('student_id');
            $table->dropColumn([
                'is_attending',
                'upgrade_vip_qty',
                'extra_reguler_qty',
                'extra_vip_qty',
            ]);
        });
    }
};
