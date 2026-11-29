<?php

use App\Models\Booking;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('email')->nullable()->after('user_id');
            $table->string('code', 12)->nullable()->after('email');
            $table->unique('code');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        // Booking lama: salin email pemilik akun, beri kode pesanan,
        // dan betulkan jumlah malam serta total yang dulu tersimpan negatif.
        DB::table('bookings')->lazyById()->each(function ($booking) {
            $email = DB::table('users')->where('id', $booking->user_id)->value('email');

            DB::table('bookings')->where('id', $booking->id)->update([
                'email' => $email === null ? null : mb_strtolower($email),
                'code' => Booking::generateCode(),
                'number_of_nights' => DB::raw('ABS(number_of_nights)'),
                'total_price' => DB::raw('ABS(total_price)'),
            ]);
        });
    }

    public function down(): void
    {
        // user_id sengaja tetap nullable agar booking tamu tidak ikut terhapus
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['email', 'code']);
        });
    }
};
