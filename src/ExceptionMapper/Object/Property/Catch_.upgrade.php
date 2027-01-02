<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property;

use PhPhD\ExceptionMapper\Object\Property\upgrade\CatchMessageToTranslateRector;
use PhPhD\ExceptionMapper\Object\Property\upgrade\RenameCatchArgumentRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'PhPhD\ExceptionalValidation\Capture' => Catch_::class,
    ]);
    $rectorConfig->ruleWithConfiguration(RenameCatchArgumentRector::class, [
        'when' => 'if',
        'condition' => 'match',
        'formatter' => 'format',
    ]);
    $rectorConfig->rule(CatchMessageToTranslateRector::class);
};
