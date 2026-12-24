<?php

namespace App\Console\Commands;

use App\Services\SearchService;
use Illuminate\Console\Command;

class ReindexSearch extends Command
{
    /**
     * @var string
     */
    protected $signature = 'search:reindex';

    /**
     * @var string
     */
    protected $description = 'Qidiruv indeksini (darslar, kitoblar, testlar) qaytadan quradi';

    public function handle(SearchService $search): int
    {
        foreach (SearchService::MODELS as $model) {
            $this->info(class_basename($model).': '.$search->reindex($model));
        }

        return self::SUCCESS;
    }
}
