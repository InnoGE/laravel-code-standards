<?php

declare(strict_types=1);

use InnoGE\CodeStandards\Rector\FacadeToHelperRector;
use InnoGE\CodeStandards\Rector\NativeStringToStrRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(FacadeToHelperRector::class);
    $rectorConfig->ruleWithConfiguration(NativeStringToStrRector::class, ['useStrHelper' => true]);
};
