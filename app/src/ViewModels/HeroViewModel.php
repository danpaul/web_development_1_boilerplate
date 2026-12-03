<?php

namespace App\ViewModels;

class HeroViewModel
{
    public function __construct(
        public string $image,
        public string $imageAlt,
        public string $headline,
        public string $intro,
    ) {
    }
}
