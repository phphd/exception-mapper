<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Tests\Stub;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Try_;

#[Try_]
final class SecretSanta
{
    public string $name;

    #[Catch_(UnacquaintedPersonException::class, if: [self::class, 'catchUnacquaintedGifteePersonException'])]
    public ?self $giftee = null;

    /** @api */
    public function catchUnacquaintedGifteePersonException(UnacquaintedPersonException $exception): bool
    {
        return $exception->personName === $this->giftee?->name;
    }
}
