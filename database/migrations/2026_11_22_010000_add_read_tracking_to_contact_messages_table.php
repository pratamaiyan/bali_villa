<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->timestamp('read_at')->nullable()->after('is_read');
            $table->foreignId('read_by')->nullable()->after('read_at')->constrained('users')->nullOnDelete();
        });

        // Pesan yang sudah ditandai dibaca sebelum kolom ini ada
        DB::table('contact_messages')->where('is_read', true)->update(['read_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('read_by');
            $table->dropColumn('read_at');
        });
    }
};
