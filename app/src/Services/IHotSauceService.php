<?php

namespace App\Services;

use App\Models\HotSauce;

interface IHotSauceService
{
    /** @return HotSauce[] */
    public function getAll(): array;
    public function get(int $id): ?HotSauce;
}
