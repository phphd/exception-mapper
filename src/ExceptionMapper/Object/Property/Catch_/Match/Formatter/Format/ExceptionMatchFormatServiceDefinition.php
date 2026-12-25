<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use Symfony\Component\DependencyInjection\Definition;

use function array_keys;
use function sprintf;

/** @internal */
final class ExceptionMatchFormatServiceDefinition
{
    public function __construct(
        private readonly Definition $definition,
        private readonly string $serviceId,
    ) {
    }

    /** Same as if we had used ->addResourceTag(ExceptionMatchFormat::class) */
    public function exclude(): void
    {
        $this->definition->addTag(
            'container.excluded',
            [
                'source' => \sprintf('by tag "%s"', ExceptionMatchFormat::class),
            ],
        );
    }

    public function genericFormatClassName(): ExceptionMatchFormatClassGenericName
    {
        $formatClassName = null;

        foreach (array_keys($this->definition->getTags()) as $tagName) {
            if (!ExceptionMatchFormatClassGenericName::isArgumentQualifiedClassName($tagName)) {
                continue;
            }

            if (null !== $formatClassName) {
                throw new LogicException(sprintf('Format service "%s" must not specify generic arguments more than once.', $this->serviceId));
            }

            $formatClassName = ExceptionMatchFormatClassGenericName::fromArgumentQualifiedClassName($tagName);
        }

        if (null === $formatClassName) {
            throw new LogicException(sprintf('Format service "%s" does not specify generic arguments. Tag it with ExceptionMatchFormat::class.\'<TResult,TServices>\', specifying your TResult and TServices.',
                $this->serviceId));
        }

        return $formatClassName;
    }

    public function getFormatClass(): string
    {
        return $this->definition->getClass() ?? $this->serviceId;
    }
}
