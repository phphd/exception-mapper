<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagMaterialization;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterGenericClassName;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterGenericClassNameIntersection;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Throwable;

use function array_map;

/** @internal */
#[CoversClass(Registry\TagMaterialization\ExceptionMatchFormatterGenericClassNameRegistrationCompilerPass::class)]
#[CoversClass(Registry\ExceptionMatchFormatterServiceDefinition::class)]
#[CoversClass(Registry\ExceptionMatchFormatterGenericClassName::class)]
final class ExceptionMatchFormatterTagMaterializationCompilerPassUnitTest extends TestCase
{
    private ExceptionMatchFormatterGenericClassNameRegistrationCompilerPass $materializationPass;

    protected function setUp(): void
    {
        parent::setUp();

        $this->materializationPass = new ExceptionMatchFormatterGenericClassNameRegistrationCompilerPass();
    }

    public function testFormatterClassGenericNameIntersectionServiceIsRegistered(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchFormatter::class => [[]],
            ExceptionMatchFormatter::class.'<'.LogicException::class.',string>' => [[]],
            ExceptionMatchFormatter::class.'<'.RuntimeException::class.',int>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->materializationPass->process($container);

        $formatterClassNameIntersectionDefinition = $container->getDefinition('formatter.formatterClassNameIntersection');

        self::assertSame(ExceptionMatchFormatterGenericClassNameIntersection::class, $formatterClassNameIntersectionDefinition->getClass());
        self::assertFalse($formatterClassNameIntersectionDefinition->isPublic());

        /** @var list<Definition> $classNameDefinitions */
        [$classNameDefinitions] = $formatterClassNameIntersectionDefinition->getArguments();

        self::assertSame([
            [ExceptionMatchFormatterGenericClassName::class, [LogicException::class, 'string']],
            [ExceptionMatchFormatterGenericClassName::class, [RuntimeException::class, 'int']],
        ], array_map(static fn(Definition $definition): array => [$definition->getClass(), $definition->getArguments()], $classNameDefinitions));

        self::assertSame([
            ExceptionMatchFormatterGenericClassNameIntersection::class => [[
                'id' => 'formatter',
            ]],
        ], $formatterClassNameIntersectionDefinition->getTags());
    }

    public function testFormatterClassGenericNameIntersectionServiceIsTaggedWithExplicitlyProvidedFormatterId(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchFormatter::class => [[
                'id' => 'custom',
            ]],
            ExceptionMatchFormatter::class.'<'.Throwable::class.',string>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->materializationPass->process($container);

        self::assertSame([
            ExceptionMatchFormatterGenericClassNameIntersection::class => [[
                'id' => 'custom',
            ]],
        ], $container->getDefinition('formatter.formatterClassNameIntersection')->getTags());
    }

    public function testMalformedQualifiedFormatterTagIsRejected(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchFormatter::class => [[]],
            ExceptionMatchFormatter::class.'<string>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Generic type "'.ExceptionMatchFormatter::class.'<string>" must match "'.ExceptionMatchFormatter::class.'<TException,TResult>" format.');

        $this->materializationPass->process($container);
    }

    public function testFormatterDefinitionWithoutQualifiedFormatterTagIsRejected(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchFormatter::class => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Formatter service "formatter" does not specify generic arguments. Define them in #[AsAlias(ExceptionMatchFormatter::class.\'<TException,TResult>\')], specifying your TException and TResult.');

        $this->materializationPass->process($container);
    }

    /** @param array<string,list<array<string,string>>> $tags */
    private function formatterDefinition(array $tags = []): Definition
    {
        $definition = new Definition(ExceptionMatchFormatter::class);

        $definition->setTags($tags);

        return $definition;
    }
}
