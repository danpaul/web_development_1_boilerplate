<?php

namespace App\Controllers;

use App\Services\IMadLibService;
use App\Services\MadLibService;

class MadLibController
{
    // The words the request body must contain.
    private const WORD_KEYS = ['noun', 'pluralNoun', 'adjective', 'verb', 'animal', 'food', 'number', 'emotion'];

    private IMadLibService $madLibService;

    // The service builds the story from the words.
    public function __construct()
    {
        $this->madLibService = new MadLibService();
    }

    public function create($vars = [])
    {
        // The response is always JSON.
        header('Content-Type: application/json');

        // TODO: read the raw request body (php://input) and decode the JSON
        //       into an associative array called $data.

        // The body must be a JSON object.
        if (!is_array($data)) {
            http_response_code(400);
            // TODO: send {"error": "Invalid JSON"} as JSON.
            return;
        }

        // Every word must be a non-empty string; keep the trimmed values.
        $words = [];
        foreach (self::WORD_KEYS as $key) {
            $value = $data[$key] ?? null;
            if (!is_string($value) || trim($value) === '') {
                http_response_code(400);
                // TODO: send {"error": "Please fill in all words"} as JSON.
                return;
            }
            $words[$key] = trim($value);
        }

        http_response_code(200);
        // TODO: send {"story": ...} as JSON, with the story from $this->madLibService->create($words).
    }
}
