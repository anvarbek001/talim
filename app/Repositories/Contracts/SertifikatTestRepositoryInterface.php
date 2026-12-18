<?php

namespace App\Repositories\Contracts;

use App\Models\SertifikatTest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SertifikatTestRepositoryInterface
{
    /**
     * @param  array{q?: string, teacher_id?: int, per_page?: int, page_name?: string}  $filters
     */
    public function all(array $filters = []): LengthAwarePaginator;

    public function create(array $data);

    public function update(SertifikatTest $sertifikatTest, array $data);

    public function delete(SertifikatTest $sertifikatTest);
}
