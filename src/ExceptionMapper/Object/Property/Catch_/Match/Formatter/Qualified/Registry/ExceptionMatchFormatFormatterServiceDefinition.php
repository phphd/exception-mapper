<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Adapter\ExceptionMatchNormalizingFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use Symfony\Component\DependencyInjection\Argument\TaggedIteratorArgument;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Reference;

use function array_filter;
use function array_map;
use function array_values;
use function class_exists;
use function implode;
use function sprintf;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_iterator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

class_exists(ContainerConfigurator::class);

/** @internal */
final class ExceptionMatchFormatFormatterServiceDefinition
{
    public function __construct(
        private readonly string $formatterReferenceId,
        private readonly string $serviceId,
        /** @var list<string> */
        private readonly array $aliasIds,
    ) {
    }

    public static function iteratorTag(): TaggedIteratorArgument
    {
        return tagged_iterator(ExceptionMatchNormalizedFormatter::class, 'id');
    }

    public function registerEndFormatterServiceDefinition(ContainerBuilder $container): void
    {
        $formatFormatterGenericClassNames = $this->genericClassNames();

        if ([] === $formatFormatterGenericClassNames) {
            throw new LogicException(sprintf('Formatter service "%s" does not specify generic arguments. Define them in #[AsAlias(ExceptionMatchFormatFormatter::class.\'<TException,TResult>\')], specifying your TException and TResult.', $this->serviceId));
        }

        $formatterGenericClassNames = array_map(
            static fn(ExceptionMatchFormatFormatterGenericClassName $className): string => $className->toFormatterClassName()->getFullTypesQualifiedClassName(),
            $formatFormatterGenericClassNames,
        );

        $container->setDefinition(
            $formatterServiceId = self::intersection($formatterGenericClassNames),
            $this->mainFormatterDefinition(),
        );

        foreach ($formatterGenericClassNames as $formatterClassName) {
            if ($formatterServiceId !== $formatterClassName) {
                $container->setAlias($formatterClassName, $formatterServiceId);
            }
        }
    }

    private function mainFormatterDefinition(): Definition
    {
        return (new Definition(ExceptionMatchNormalizingFormatter::class, [
            new Reference($this->serviceId),
            tagged_locator(ExceptionMatchFormatServices::class, 'format'),
        ]))
            ->setAutoconfigured(autoconfigured: true)
            ->addTag(ExceptionMatchNormalizedFormatter::class, [
                'id' => $this->formatterReferenceId,
            ])
        ;
    }

    /** @return list<ExceptionMatchFormatFormatterGenericClassName> */
    private function genericClassNames(): array
    {
        $formatFormatterNames = array_filter($this->serviceIds(), ExceptionMatchFormatFormatterGenericClassName::isGeneric(...));

        return array_values(array_map(ExceptionMatchFormatFormatterGenericClassName::fromArgumentQualifiedClassName(...), $formatFormatterNames));
    }

    /** @return non-empty-list<string> */
    private function serviceIds(): array
    {
        return [$this->serviceId, ...$this->aliasIds];
    }

    /** @param list<string> $classNames */
    private static function intersection(array $classNames): string
    {
        return implode('&', $classNames);
    }
}
