<?php

/**
 * Flag a stop as removed. The optimizer will not add it again.
 *
 * @param  array<string, mixed>  $data  Keys are ids. Values are rows.
 */
function flagged(array $data): void {}

/** One sentence about an external limit, e.g. 20 requests per minute. */
function allowed(): void {}

/**
 * @return array<string, mixed>
 */
function typesOnly(): array
{
    // Clear the marker so the order can come back.
    // Otherwise it stays blacklisted.
    $a = 1;

    // One thought that wraps
    // over two lines.
    $b = 2;

    // $a = compute();
    // $b = Foo::bar($a);

    return [$a, $b];
}
