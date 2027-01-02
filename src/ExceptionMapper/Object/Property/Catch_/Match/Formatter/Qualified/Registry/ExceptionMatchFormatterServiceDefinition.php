<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Adapter\ExceptionMatchTargetFormatterAdapter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use Symfony\Component\DependencyInjection\Argument\TaggedIteratorArgument;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Reference;
use Webmozart\Assert\Assert;

use function array_filter;
use function array_keys;
use function array_map;
use function array_values;
use function class_exists;
use function explode;
use function implode;
use function sprintf;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_iterator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_locator;

class_exists(ContainerConfigurator::class);

/** @internal */
final class ExceptionMatchFormatterServiceDefinition
{
    /** @var ?list<ExceptionMatchFormatterGenericClassName> */
    private ?array $tagGenericClassNames = null;

    public function __construct(
        private readonly Definition $definition,
        private readonly string $formatterReferenceId,
        private readonly string $serviceId,
        /** @var null|list<string> */
        private readonly ?array $aliasIds,
    ) {
    }

    public static function iteratorTag(): TaggedIteratorArgument
    {
        return tagged_iterator(ExceptionMatchFormatter::class, 'id');
    }

    public function autoconfigureGenericClassTags(): void
    {
        if (!$this->definition->isAutoconfigured()) {
            return;
        }

        foreach ($this->serviceIdsGenericClassNames() as $formatterClassName) {
            $this->autoconfigureGenericClassTag($formatterClassName);
        }

        $this->tagGenericClassNames = null;
    }

    private function autoconfigureGenericClassTag(ExceptionMatchFormatterGenericClassName $formatterClassName): void
    {
        $this->retag(
            $formatterClassName::getBaseClassName(),
            $formatterClassName->getFullTypesQualifiedClassName(),
        );
    }

    public function registerGenericClassNameIntersectionServiceDefinition(ContainerBuilder $container): void
    {
        $this->assertGenericArgumentsSpecified($this->tagGenericClassNames());

        $container->setDefinition($this->serviceId.'.formatterClassNameIntersection', $this->genericClassNameIntersectionDefinition());
    }

    private function genericClassNameIntersectionDefinition(): Definition
    {
        return (new Definition(ExceptionMatchFormatterGenericClassNameIntersection::class, [$this->genericClassNameDefinitions()]))
            ->addTag(ExceptionMatchFormatterGenericClassNameIntersection::class, ['id' => $this->formatterReferenceId])
        ;
    }

    /** @return list<Definition> */
    private function genericClassNameDefinitions(): array
    {
        return array_map(
            self::genericClassNameDefinition(...),
            $this->tagGenericClassNames(),
        );
    }

    private static function genericClassNameDefinition(ExceptionMatchFormatterGenericClassName $className): Definition
    {
        return new Definition(
            $className::class,
            [
                $className->getExceptionType(),
                $className->getResultType(),
            ],
        );
    }

    /** @param list<ExceptionMatchFormatterGenericClassName> $genericClassNames */
    private function assertGenericArgumentsSpecified(array $genericClassNames): void
    {
        if ([] === $genericClassNames) {
            throw new LogicException(sprintf('Formatter service "%s" does not specify generic arguments. Define them in #[AsAlias(ExceptionMatchFormatter::class.\'<TException,TResult>\')], specifying your TException and TResult.', $this->serviceId));
        }
    }

    public function registerTargetFormatterServiceDefinition(ContainerBuilder $container): void
    {
        $genericClassNames = $this->tagGenericClassNames();

        $this->assertGenericArgumentsSpecified($genericClassNames);

        $targetFormatterClassNames = array_map(
            static fn(ExceptionMatchFormatterGenericClassName $className): string => $className->getTargetFormatterClassName(),
            $genericClassNames,
        );

        $container->setDefinition(
            $targetFormatterServiceId = implode('&', $targetFormatterClassNames),
            $this->targetFormatterDefinition(),
        );

        foreach ($targetFormatterClassNames as $targetFormatterClassName) {
            if ($targetFormatterServiceId !== $targetFormatterClassName) {
                $container->setAlias($targetFormatterClassName, $targetFormatterServiceId);
            }
        }
    }

    private function targetFormatterDefinition(): Definition
    {
        return (new Definition(ExceptionMatchTargetFormatterAdapter::class, [
            new Reference($this->serviceId),
            tagged_locator(ExceptionMatchFormatServices::class, 'format'),
        ]))
            ->addTag(ExceptionMatchTargetFormatter::class, ['id' => $this->formatterReferenceId])
            ;
    }

    /** @return list<ExceptionMatchFormatterGenericClassName> */
    private function tagGenericClassNames(): array
    {
        return $this->tagGenericClassNames
            ??= self::genericClassNames(array_keys($this->definition->getTags()));
    }

    /** @return list<ExceptionMatchFormatterGenericClassName> */
    private function serviceIdsGenericClassNames(): array
    {
        return self::genericClassNames($this->serviceIds());
    }

    /** @return non-empty-list<string> */
    private function serviceIds(): array
    {
        Assert::notNull($this->aliasIds);

        return [...explode('&', $this->serviceId), ...$this->aliasIds];
    }

    /**
     * @param list<string> $names
     *
     * @return list<ExceptionMatchFormatterGenericClassName>
     */
    private static function genericClassNames(array $names): array
    {
        // Must be kept on a separate line, lest PHP 8.1 fails with a segmentation fault:
        // https://github.com/php/php-src/issues/14003
        $formatterNames = array_filter(
            $names,
            ExceptionMatchFormatterGenericClassName::isGeneric(...),
        );

        return array_values(array_map(
            ExceptionMatchFormatterGenericClassName::fromArgumentQualifiedClassName(...),
            $formatterNames,
        ));
    }

    private function retag(string $tagName, string $asName): void
    {
        $this->tag($asName, $this->tagAttributes($tagName));
    }

    /** @return array<string,mixed> */
    private function tagAttributes(string $tag): array
    {
        /** @var array{array<string,mixed>} $tagAttributesList */
        $tagAttributesList = $this->definition->getTag($tag);

        Assert::count($tagAttributesList, 1);

        [$tagAttributes] = $tagAttributesList;

        return $tagAttributes;
    }

    /** @param array<string,mixed> $attributes */
    private function tag(string $tagName, array $attributes): void
    {
        if ($this->definition->hasTag($tagName)) {
            return;
        }

        $this->definition->addTag($tagName, $attributes);

        $this->tagGenericClassNames = null;
    }
}
