<?php

namespace App\Repositories;

use App\Models\HotSauce;

/**
 * Reads the hot sauces from a hardcoded JSON file.
 *
 * WARNING — DEMO ONLY
 * Hardcoded JSON data is used here only so this Bootstrap demo runs without a database.
 * Do NOT do this in your own project: store your data in a real database, create the
 * tables with Phinx migrations and read them with PDO (see Framework\Repository).
 */
class HotSauceRepository implements IHotSauceRepository
{
    private const DATA_FILE = __DIR__ . '/../Data/hot-sauces.json';

    public function getAll(): array
    {
        $rows = json_decode(file_get_contents(self::DATA_FILE), true, flags: JSON_THROW_ON_ERROR);
        return array_map(fn(array $row) => $this->toHotSauce($row), $rows);
    }

    public function get(int $id): ?HotSauce
    {
        foreach ($this->getAll() as $hotSauce) {
            if ($hotSauce->id === $id) {
                return $hotSauce;
            }
        }
        return null;
    }

    private function toHotSauce(array $row): HotSauce
    {
        $hotSauce = new HotSauce();
        $hotSauce->id = (int) $row['id'];
        $hotSauce->name = $row['name'];
        $hotSauce->flavour = $row['flavour'];
        $hotSauce->tagline = $row['tagline'];
        $hotSauce->heat = (int) $row['heat'];
        $hotSauce->description = $row['description'];
        $hotSauce->price = (float) $row['price'];
        $hotSauce->image = $row['image'];
        return $hotSauce;
    }
}
