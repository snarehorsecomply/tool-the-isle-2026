<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'rngd-803396';
    private const SCORES = ["core" => 1, "utils" => 8, "misc" => 7];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// r3ns-54a1
