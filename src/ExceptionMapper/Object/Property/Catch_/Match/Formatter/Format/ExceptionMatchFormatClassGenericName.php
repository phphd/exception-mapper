<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use Webmozart\Assert\Assert;

use function preg_match;
use function preg_quote;
use function sprintf;
use function str_starts_with;

/** @internal */
final class ExceptionMatchFormatClassGenericName
{
    private const GENERIC_CLASS_NAME_FORMAT = ExceptionMatchFormat::class.'<TResult,TServices>';

    public function __construct(
        private readonly string $resultType,
        /** @var class-string<ExceptionMatchFormatServices> */
        private readonly string $servicesType,
    ) {
    }

    public static function fromArgumentQualifiedClassName(string $className): self
    {
        Assert::true(self::isArgumentQualifiedClassName($className));

        $classArguments = self::parseArguments($className);

        return new self($classArguments['TResult'], $classArguments['TServices']);
    }

    public static function isArgumentQualifiedClassName(string $name): bool
    {
        return str_starts_with($name, ExceptionMatchFormat::class.'<');
    }

    public function getResultType(): string
    {
        return $this->resultType;
    }

    /** @return class-string<ExceptionMatchFormatServices> */
    public function getServicesType(): string
    {
        return $this->servicesType;
    }

    /** @return array{TResult:string,TServices:class-string<ExceptionMatchFormatServices>} */
    private static function parseArguments(string $className): array
    {
        $typeNamePattern = '[\w\\\\]+';
        $genericClassNamePattern = '/^'.preg_quote(ExceptionMatchFormat::class, '/').'<(?<TResult>'.$typeNamePattern.'),(?<TServices>'.$typeNamePattern.')>$/';

        if (1 !== preg_match($genericClassNamePattern, $className, $typeArguments)) {
            throw new LogicException(sprintf('Generic type "%s" must match "%s" format.', $className, self::GENERIC_CLASS_NAME_FORMAT));
        }

        /** @var array{TResult:string,TServices:class-string<ExceptionMatchFormatServices>} $typeArguments */
        return $typeArguments;
    }
}
