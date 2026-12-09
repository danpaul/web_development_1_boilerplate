<?php

namespace App\Controllers;

use App\Services\IMadLibService;
use App\Services\MadLibService;

class MadLibController
{
    private const WORD_KEYS = ['noun', 'pluralNoun', 'adjective', 'verb', 'animal', 'food', 'number', 'emotion'];

    private IMadLibService $madLibService;

    public function __construct()
    {
        $this->madLibService = new MadLibService();
    }

    public function create($vars = [])
    {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON']);
            return;
        }

        $words = [];
        foreach (self::WORD_KEYS as $key) {
            $value = $data[$key] ?? null;
            if (!is_string($value) || trim($value) === '') {
                http_response_code(400);
                echo json_encode(['error' => 'Please fill in all words']);
                return;
            }
            $words[$key] = trim($value);
        }

        http_response_code(200);
        echo json_encode(['story' => $this->madLibService->create($words)]);
    }
}
