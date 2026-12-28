<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatFormatter;
use Webmozart\Assert\Assert;

use function str_starts_with;
use function strlen;
use function substr;

/** @internal */
final class ExceptionMatchFormatFormatterGenericClassName
{
    private function __construct(
        private readonly string $className,
    ) {
    }

    public static function fromArgumentQualifiedClassName(string $className): self
    {
        Assert::true(self::isGeneric($className));

        return new self($className);
    }

    public static function isGeneric(string $name): bool
    {
        return str_starts_with($name, ExceptionMatchFormatFormatter::class.'<');
    }

    public function toFormatterClassName(): ExceptionMatchFormatterGenericClassName
    {
        $classArguments = substr($this->className, strlen(ExceptionMatchFormatFormatter::class));

        return ExceptionMatchFormatterGenericClassName::fromArgumentQualifiedClassName(ExceptionMatchFormatter::class.$classArguments);
    }
}
