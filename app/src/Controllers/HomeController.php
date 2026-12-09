<?php

namespace App\Controllers;

use App\ViewModels\HomeViewModel;

class HomeController
{
    public function index($vars = [])
    {
        $model = new HomeViewModel('Train Ride to Haarlem');
        require __DIR__ . '/../Views/home/index.php';
    }
}