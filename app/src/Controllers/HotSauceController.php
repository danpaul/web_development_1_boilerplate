<?php

namespace App\Controllers;

use App\Services\HotSauceService;
use App\Services\IHotSauceService;
use App\ViewModels\HeroViewModel;
use App\ViewModels\HotSaucesViewModel;
use App\ViewModels\HotSauceViewModel;

class HotSauceController
{
    private IHotSauceService $hotSauceService;

    public function __construct()
    {
        $this->hotSauceService = new HotSauceService();
    }

    public function index($vars = [])
    {
        $hero = new HeroViewModel(
            'hot-sauce-hero.jpg',
            'A bottle of Polderpit Hot Sauce Co. sauce on the Grote Markt in Haarlem',
            'Hot sauce, brewed in Haarlem',
            'Eight small-batch sauces inspired by the city we love, from gentle jalapeño to merciless ghost pepper.',
        );
        $model = new HotSaucesViewModel('Polderpit Hot Sauce Co.', $hero, $this->hotSauceService->getAll());
        require __DIR__ . '/../Views/hot-sauces/index.php';
    }

    public function show($vars = [])
    {
        $hotSauce = $this->hotSauceService->get((int) $vars['id']);
        if ($hotSauce === null) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }
        $model = new HotSauceViewModel($hotSauce->name, $hotSauce);
        require __DIR__ . '/../Views/hot-sauces/show.php';
    }
}
