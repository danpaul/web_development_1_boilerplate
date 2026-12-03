<?php

namespace App\Services;

use App\Models\HotSauce;
use App\Repositories\HotSauceRepository;
use App\Repositories\IHotSauceRepository;

class HotSauceService implements IHotSauceService
{
    private IHotSauceRepository $hotSauceRepository;

    public function __construct()
    {
        $this->hotSauceRepository = new HotSauceRepository();
    }

    public function getAll(): array
    {
        return $this->hotSauceRepository->getAll();
    }

    public function get(int $id): ?HotSauce
    {
        return $this->hotSauceRepository->get($id);
    }
}
