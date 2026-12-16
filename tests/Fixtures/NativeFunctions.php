<?php

$value = trim(' a ');
$length = strlen($value);
$safe = mb_strlen($value);
$mapped = array_map(fn (string $item): string => $item, [$value]);
$isKnown = in_array($value, ['a', 'b'], true);
$isListed = in_array($value, $mapped, true);
str_replace('a', 'b', $value, $count);
$callback = trim(...);
$left = str_pad($value, 3, '0', STR_PAD_LEFT);
$right = str_pad($value, 3);
