<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'rngd-803396';
    private const SCORES = ["core" => 5, "utils" => 4, "misc" => 4];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// n92n-458e
