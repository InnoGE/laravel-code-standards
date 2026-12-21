<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([__DIR__.'/../../../../config/rector.php', __DIR__.'/../../../../config/rector-helpers.php']);
};
