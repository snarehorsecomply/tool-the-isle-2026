<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'rngd-803396';
    private const SCORES = ["core" => 8, "utils" => 2, "misc" => 6];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// kwbf-1c7b
