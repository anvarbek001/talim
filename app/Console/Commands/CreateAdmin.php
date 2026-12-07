<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Admin hisobini yaratadi (yoki mavjud hisobga admin roli va yangi parol
 * beradi). Parol terminalda yashirin so'raladi — buyruq tarixida qolmaydi.
 * Shu login/parol bilan admin panelga ham, Telegram botga ham kiriladi.
 */
class CreateAdmin extends Command
{
    /**
     * @var string
     */
    protected $signature = 'admin:create
                            {email : admin@gmail.com}
                            {--name=Administrator : Admin}';

    /**
     * @var string
     */
    protected $description = 'Admin hisobini yaratadi (admin panel va Telegram bot uchun)';

    public function handle(): int
    {
        $email = mb_strtolower(trim($this->argument('email')));

        if (Validator::make(['email' => $email], ['email' => ['required', 'email']])->fails()) {
            $this->error("Email noto'g'ri: {$email}");

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user && ! $this->confirm("{$email} allaqachon mavjud. Unga admin roli va yangi parol berilsinmi?", true)) {
            return self::FAILURE;
        }

        $password = (string) $this->secret('Parol (kamida 8 belgi)');

        $validator = Validator::make(
            ['password' => $password],
            ['password' => ['required', Password::min(8)]],
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first('password'));

            return self::FAILURE;
        }

        if ($password !== (string) $this->secret('Parolni takrorlang')) {
            $this->error('Parollar mos kelmadi.');

            return self::FAILURE;
        }

        $user ??= new User(['email' => $email, 'name' => $this->option('name')]);
        $user->password = $password;
        $user->email_verified_at ??= now();
        $user->save();
        $user->assignRole('admin');

        $this->info("Admin tayyor: {$email}");
        $this->line('Admin panel: '.route('admin.dashboard'));
        $this->line('Telegram bot: /start → shu email va parol');

        return self::SUCCESS;
    }
}
