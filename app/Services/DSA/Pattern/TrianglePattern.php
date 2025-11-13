<?php

namespace App\Services\DSA\Pattern;

class TrianglePattern
{
    public function generate($n)
    {
        $pattern = [];

        for ($i = 1; $i <= $n; $i++) {
            $pattern[] = str_repeat('* ', $i);
        }

        return $pattern;
    }
}
