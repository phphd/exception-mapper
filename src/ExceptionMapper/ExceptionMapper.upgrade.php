<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper;

use PhPhD\ExceptionMapper;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'PhPhD\ExceptionalValidation\Mapper\ExceptionMapper' => ExceptionMapper::class,
    ]);
};
