<?php

namespace App\Services;

interface IMadLibService
{
    /**
     * @param array<string, string> $words keys: noun, pluralNoun, adjective, verb, animal, food, number, emotion
     */
    public function create(array $words): string;
}
