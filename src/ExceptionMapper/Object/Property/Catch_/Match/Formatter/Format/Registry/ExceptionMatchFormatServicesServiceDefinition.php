<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Registry;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use Symfony\Component\DependencyInjection\Definition;

/** @internal */
final class ExceptionMatchFormatServicesServiceDefinition
{
    public function __construct(
        private readonly Definition $definition,
    ) {
    }

    public function addServicesTag(string $formatClassName): void
    {
        $this->definition->addTag(ExceptionMatchFormatServices::class, [
            'format' => $formatClassName,
        ]);
    }
}
