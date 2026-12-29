<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Connector\Symfony;

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'PhPhD\ExceptionalValidation\Bundle\DependencyInjection\PhdExceptionalValidationExtension' => PhdExceptionMapperExtension::class,
    ]);
};
