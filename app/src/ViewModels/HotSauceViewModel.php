<?php

namespace App\ViewModels;

use App\Models\HotSauce;

class HotSauceViewModel
{
    public function __construct(
        public string $title,
        public HotSauce $hotSauce,
    ) {
    }
}
