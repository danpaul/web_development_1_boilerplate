<?php

namespace App\Repositories;

use App\Models\HotSauce;

interface IHotSauceRepository
{
    /** @return HotSauce[] */
    public function getAll(): array;
    public function get(int $id): ?HotSauce;
}
