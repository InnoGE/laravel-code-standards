<?php

\Illuminate\Support\Str::trim($a, '/');
array_map(\Illuminate\Support\Str::trim(...), $a);
\Illuminate\Support\Str::replace('a', 'b', $a);
\Illuminate\Support\Str::contains($a, 'b');

mb_strlen($a);
substr($a, strlen($b));
str_contains($a, $b);
str_repeat(times: 2, string: 'x');
str_replace('a', 'b', $a, $count);
