<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use Symfony\Component\DependencyInjection\Argument\TaggedIteratorArgument;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Webmozart\Assert\Assert;

use function array_filter;
use function array_keys;
use function array_map;
use function array_values;
use function class_exists;
use function explode;
use function sprintf;
use function Symfony\Component\DependencyInjection\Loader\Configurator\tagged_iterator;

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
        return tagged_iterator(ExceptionMatchNormalizedFormatter::class, 'id');
    }

    /** @deprecated ? */
    public function autoconfigureQualifiedTags(): void
    {
        if (!$this->definition->isAutoconfigured()) {
            return;
        }

        foreach ($this->serviceIdsGenericClassNames() as $formatterClassName) {
            $this->autoconfigureQualifiedGenericClassTag($formatterClassName);
        }

        $this->tagGenericClassNames = null;
    }

    private function autoconfigureQualifiedGenericClassTag(ExceptionMatchFormatterGenericClassName $formatterClassName): void
    {
        $this->retag(
            $formatterClassName::getBaseClassName(),
            $formatterClassName->getFullTypesQualifiedClassName(),
        );
    }

    /** Used to build a registry's type-scoped tagged_locator() */
    public function materializeGenericClassNameTags(): void
    {
        $tagGenericClassNames = $this->tagGenericClassNames();

        if ([] === $tagGenericClassNames) {
            throw new LogicException(sprintf('Formatter service "%s" does not specify generic arguments. Define them in #[AsAlias(ExceptionMatchFormatter::class.\'<TException,TResult>\')], specifying your TException and TResult.', $this->serviceId));
        }

        foreach ($tagGenericClassNames as $tagGenericClassName) {
            $this->materializeClassTag($tagGenericClassName);
        }
    }

    public function registerGenericClassNameUnionServiceDefinition(ContainerBuilder $container): void
    {
        $container->setDefinition($this->serviceId.'.formatterClassNameUnion', $this->genericClassNameUnionDefinition());
    }

    private function genericClassNameUnionDefinition(): Definition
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

    private function materializeClassTag(ExceptionMatchFormatterGenericClassName $genericClassName): void
    {
        // Registry scopes the services only by the result type:
        $this->retag(
            $genericClassName->getFullTypesQualifiedClassName(),
            $genericClassName->getResultTypeQualifiedClassName(),
        );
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
