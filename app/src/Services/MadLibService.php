<?php

namespace App\Services;

class MadLibService implements IMadLibService
{
    public function create(array $words): string
    {
        $stories = [
            "The intercity to Haarlem was packed, so I had to stand next to a {$words['noun']} in the doorway. "
                . "A man across the aisle was selling {$words['pluralNoun']} out of his backpack. "
                . "When the lights flickered, everyone went {$words['adjective']} and began to {$words['verb']}. "
                . "Then a {$words['animal']} climbed onto the luggage rack and dropped a {$words['food']} on my head. "
                . "The display said we were {$words['number']} minutes late, but nobody seemed to care. "
                . "I stepped off in Haarlem feeling strangely {$words['emotion']}.",

            "My OV-chipkaart beeped twice, which is never a good sign. "
                . "On the platform, a {$words['noun']} was blocking the stairs and the conductor was juggling {$words['pluralNoun']}. "
                . "The train that finally arrived was the most {$words['adjective']} train I have ever seen. "
                . "To pass the time, the whole carriage decided to {$words['verb']} together. "
                . "A {$words['animal']} in first class offered me half of its {$words['food']}. "
                . "We stopped {$words['number']} times between stations, and I arrived at Inholland feeling {$words['emotion']}.",

            "Today NS replaced my train with a bus, and the bus with a {$words['noun']}. "
                . "The driver handed every passenger a bag of {$words['pluralNoun']} as an apology. "
                . "The road was so {$words['adjective']} that I could only {$words['verb']} the whole way. "
                . "Behind me, a {$words['animal']} kept asking if anyone wanted a {$words['food']}. "
                . "It took {$words['number']} minutes to reach Haarlem Station. "
                . "I walked into class late, but honestly {$words['emotion']}.",
        ];

        return $stories[array_rand($stories)];
    }
}