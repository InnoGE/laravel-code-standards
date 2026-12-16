<?php

use Illuminate\Support\Str;

Str::trim($a, '/');
array_map(Str::trim(...), $a);
Str::replace('a', 'b', $a);
Str::contains($a, 'b');

mb_strlen($a);
substr($a, strlen($b));
str_contains($a, $b);
str_repeat(times: 2, string: 'x');
str_replace('a', 'b', $a, $count);
str_pad($a, 3, '0', STR_PAD_LEFT);
