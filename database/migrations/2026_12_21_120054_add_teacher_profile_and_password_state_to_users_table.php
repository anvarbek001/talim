<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * O'qituvchining ommaviy profili (bio, fan, tajriba, ijtimoiy tarmoqlar) va
     * foydalanuvchi o'zi parol o'rnatganmi (Google orqali kirganlarda parol yo'q).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('bio')->nullable()->after('avatar');
            $table->string('teaching_subject', 120)->nullable()->after('bio');
            $table->unsignedTinyInteger('experience_years')->nullable()->after('teaching_subject');
            $table->string('telegram_url')->nullable()->after('experience_years');
            $table->string('instagram_url')->nullable()->after('telegram_url');
            $table->string('youtube_url')->nullable()->after('instagram_url');
            $table->timestamp('password_set_at')->nullable()->after('password');
        });

        // Parol bilan ro'yxatdan o'tganlar — parol bor. Google orqali yaratilgan hisobda email
        // yaratilgan zahoti tasdiqlanadi va google_id bor — ularda parol yo'q (tasodifiy qiymat).
        DB::table('users')->update(['password_set_at' => DB::raw('created_at')]);
        DB::table('users')
            ->whereNotNull('google_id')
            ->whereNotNull('email_verified_at')
            ->get(['id', 'created_at', 'email_verified_at'])
            ->filter(fn (object $user): bool => $user->created_at !== null
                && abs(strtotime($user->email_verified_at) - strtotime($user->created_at)) <= 10)
            ->pluck('id')
            ->chunk(500)
            ->each(fn ($ids) => DB::table('users')->whereIn('id', $ids->all())->update(['password_set_at' => null]));
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bio', 'teaching_subject', 'experience_years', 'telegram_url', 'instagram_url', 'youtube_url', 'password_set_at']);
        });
    }
};
