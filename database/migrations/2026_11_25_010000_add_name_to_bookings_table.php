<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('name')->nullable()->after('user_id');
        });

        // Booking lama: salin nama dari akun pemiliknya
        DB::table('bookings')->whereNotNull('user_id')->lazyById()->each(function ($booking) {
            DB::table('bookings')->where('id', $booking->id)->update([
                'name' => DB::table('users')->where('id', $booking->user_id)->value('name'),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }
};
