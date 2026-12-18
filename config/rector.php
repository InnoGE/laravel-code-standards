<?php

declare(strict_types=1);

use InnoGE\CodeStandards\Rector\EnumCaseCheckToMatchRector;
use InnoGE\CodeStandards\Rector\NativeStringToStrRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(NativeStringToStrRector::class);
    $rectorConfig->rule(EnumCaseCheckToMatchRector::class);
    $rectorConfig->importNames(importDocBlockNames: false);
    $rectorConfig->importShortClasses(false);
};
