<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Translator;

use Symfony\Contracts\Translation\TranslatorInterface;

/** @internal */
final class SymfonyTranslator
{
    /** @api */
    public function __construct(
        private readonly TranslatorInterface $translator,
        private readonly string $translationDomain,
        private readonly ?string $locale = null,
    ) {
    }

    /** @param array<array-key,mixed> $parameters */
    public function __invoke(string $id, ?int $count = null, array $parameters = [], ?string $domain = null): string
    {
        if (null !== $count) {
            /** @see \Symfony\Component\Validator\Violation\ConstraintViolationBuilder::addViolation() */
            $parameters['%count%'] = $count;
        }

        return $this->translator->trans($id, $parameters, domain: $domain ?? $this->translationDomain, locale: $this->locale);
    }
}
