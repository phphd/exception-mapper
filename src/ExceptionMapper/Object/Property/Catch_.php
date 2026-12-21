<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property;

use Attribute;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use Throwable;

use function is_array;
use function is_callable;

/**
 * @api
 *
 * @template T1 of Throwable
 * @template T2 of Throwable (redundant, but can't be omitted due to {@see https://github.com/phpstan/phpstan/issues/13875})
 * @template TResult = mixed
 */
#[Attribute(flags: Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
final class Catch_
{
    public function __construct(
        /** @var class-string<T1&T2> */
        private readonly string $exception,
        /** @var null|class-string|array{class-string,non-empty-string}|callable-string The origin of the exception */
        private readonly array|string|null $from = null,
        /** @var ?class-string<MatchCondition<contravariant T1>> The match condition class contravariant to exception */
        private readonly ?string $match = null,
        /** @var ?array{object|class-string,string} */
        private readonly ?array $if = null,
        /** @var null|ExceptionMatchFormatter<contravariant T2,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>|class-string<ExceptionMatchFormatter<contravariant T2,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>> The formatter (class) contravariant to exception */
        private readonly ExceptionMatchFormatter|string|null $format = null,
    ) {
    }

    /** @return class-string<T1&T2> */
    public function getExceptionClass(): string
    {
        return $this->exception;
    }

    /** @return null|array{class-string,non-empty-string}|array{class-string,null}|array{null,callable-string} */
    public function getFrom(): ?array
    {
        if (null === $this->from) {
            return null;
        }

        if (is_array($this->from)) {
            return $this->from;
        }

        // callable-string
        if (is_callable($this->from)) {
            return [null, $this->from];
        }

        // class-string
        return [$this->from, null];
    }

    /** @return ?class-string<MatchCondition<T1>> */
    public function getMatch(): ?string
    {
        /**
         * MatchCondition<contravariant T> is MatchCondition<T>:
         * MatchCondition<Throwable> is MatchCondition<RuntimeException>
         *
         * @phpstan-var ?class-string<MatchCondition<T1>>
         */
        return $this->match;
    }

    /** @return ?array{object|class-string,string} */
    public function getIf(): ?array
    {
        return $this->if;
    }

    /** @return null|ExceptionMatchFormatter<T2,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>|class-string<ExceptionMatchFormatter<T2,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>> */
    public function getFormat(): ExceptionMatchFormatter|string|null
    {
        /**
         * Formatter<contravariant T> is Formatter<T>:
         * Formatter<Throwable> is Formatter<RuntimeException>
         *
         * @phpstan-var null|ExceptionMatchFormatter<T2,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>|class-string<ExceptionMatchFormatter<T2,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>>
         */
        return $this->format;
    }
}
