<?php

namespace App\Console\Commands;

use App\Models\Merchant;
use Illuminate\Console\Command;

class CreateMerchant extends Command
{
    /**
     * @var string
     */
    protected $signature = 'merchant:create
                            {name : Tashqi loyiha nomi}
                            {--callback= : To\'lov natijasi yuboriladigan URL}
                            {--return= : To\'lovdan so\'ng foydalanuvchi qaytadigan URL}';

    /**
     * @var string
     */
    protected $description = "To'lov API'sidan foydalanadigan tashqi loyiha (merchant) yaratadi va API kalit beradi";

    public function handle(): int
    {
        ['merchant' => $merchant, 'api_key' => $apiKey] = Merchant::register([
            'name' => $this->argument('name'),
            'callback_url' => $this->option('callback'),
            'return_url' => $this->option('return'),
        ]);

        $this->info("Merchant yaratildi: #{$merchant->id} {$merchant->name}");
        $this->line("API key:        {$apiKey}");
        $this->line("Callback secret: {$merchant->secret}");
        $this->warn("API kalitni hozir saqlab oling — u qayta ko'rsatilmaydi.");

        return self::SUCCESS;
    }
}
