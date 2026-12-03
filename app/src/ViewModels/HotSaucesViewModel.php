<?php

namespace App\ViewModels;

class HotSaucesViewModel
{
    /**
     * @param \App\Models\HotSauce[] $hotSauces
     */
    public function __construct(
        public string $title,
        public HeroViewModel $hero,
        /** @var \App\Models\HotSauce[] */
        public array $hotSauces,
    ) {
    }
}
