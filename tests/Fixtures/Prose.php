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

/**
 * First paragraph (see below)
 *
 * Second paragraph {@see Foo}
 */
function paragraphs(): void {}

flagged(
    ['id' => 1], // First sentence. Second sentence.
);

// Frist gem. Art. 6 Abs. 1 DSGVO, gilt ab dem 1. Januar zzgl. Puffer
$limits = [
    'gross' => 1, // First item is gross.
    'net' => 2, // Second item is net.
];
