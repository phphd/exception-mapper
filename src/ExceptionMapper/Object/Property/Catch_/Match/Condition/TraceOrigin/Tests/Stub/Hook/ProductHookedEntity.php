<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\TraceOrigin\Tests\Stub\Hook;

use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Validation;

final class ProductHookedEntity
{
    public string $title {
        set {
            $validate = Validation::createCallable(new NotBlank());

            /** @phpstan-var string $title */
            $title = $validate($value);

            $this->title = $title;
        }
    }

    public string $emailTitle {
        get {
            $validate = Validation::createCallable(new Email());

            /** @phpstan-var string $emailTitle */
            $emailTitle = $validate($this->title);

            return $emailTitle;
        }
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /** @psalm-suppress PossiblyUnusedReturnValue */
    public function getEmailTitle(): string
    {
        return $this->emailTitle;
    }
}
