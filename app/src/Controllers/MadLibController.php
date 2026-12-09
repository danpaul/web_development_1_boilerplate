<?php

namespace App\Controllers;

use App\Services\IMadLibService;
use App\Services\MadLibService;

class MadLibController
{
    private IMadLibService $madLibService;

    public function __construct()
    {
        $this->madLibService = new MadLibService();
    }

    public function create($vars = [])
    {
        // Stub: the result is not used yet. Later the words will come from the request body.
        $this->madLibService->create();

        http_response_code(501);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Not implemented yet']);
    }
}
