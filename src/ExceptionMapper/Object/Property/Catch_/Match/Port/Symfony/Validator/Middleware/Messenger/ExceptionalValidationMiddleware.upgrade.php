<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port\Symfony\Validator\Middleware\Messenger;

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'PhPhD\ExceptionalValidation\Middleware\Messenger\ExceptionalValidationMiddleware' => ExceptionalValidationMiddleware::class,
        'PhPhD\ExceptionalValidation\Handler\ExceptionHandler' => MiddlewareInterface::class, // implement middleware instead
    ]);
};
