<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber;

use Closure;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use Throwable;

/**
 * @api
 *
 * @implements ExceptionMatchTranscriber<Throwable>
 */
final class Translate implements ExceptionMatchTranscriber
{
    public function __construct(
        private readonly string $id,
        private readonly ?int $count = null,
        /** @var array<array-key,mixed> */
        private readonly array $parameters = [],
        private readonly ?string $domain = null,
    ) {
    }

    /** @param Closure(string,?int,array<array-key,mixed>,?string):string $translate */
    public function translate(Closure $translate): string
    {
        return $translate($this->id, $this->count, $this->parameters, $this->domain);
    }

    public function transcribe(ExceptionMatch $exceptionMatch): self
    {
        return $this;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getCount(): ?int
    {
        return $this->count;
    }

    /** @return array<array-key,mixed> */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function getDomain(): ?string
    {
        return $this->domain;
    }
}
