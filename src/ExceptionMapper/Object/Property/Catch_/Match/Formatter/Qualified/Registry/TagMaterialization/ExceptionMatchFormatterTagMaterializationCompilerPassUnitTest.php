<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagMaterialization;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;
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
#[CoversClass(Registry\TagMaterialization\ExceptionMatchFormatterTagMaterializationCompilerPass::class)]
#[CoversClass(Registry\ExceptionMatchFormatterServiceDefinition::class)]
#[CoversClass(Registry\ExceptionMatchFormatterGenericClassName::class)]
final class ExceptionMatchFormatterTagMaterializationCompilerPassUnitTest extends TestCase
{
    private ExceptionMatchFormatterTagMaterializationCompilerPass $materializationPass;

    protected function setUp(): void
    {
        parent::setUp();

        $this->materializationPass = new ExceptionMatchFormatterTagMaterializationCompilerPass();
    }

    public function testQualifiedFormatterTagIsMaterializedIntoAResultTypeQualifiedFormatterTag(): void
    {
        $formatterDefinition = $this->formatterDefinition($initialTags = [
            ExceptionMatchTargetFormatter::class => [[]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->materializationPass->process($container);

        self::assertSame($initialTags + [
            ExceptionMatchTargetFormatter::class.'<*,string>' => [[]],
        ], $formatterDefinition->getTags());
    }

    public function testQualifiedFormatterTagsMaterializeIntoAOneTypeQualifiedTagPerResultType(): void
    {
        $formatterDefinition = $this->formatterDefinition($initialTags = [
            ExceptionMatchTargetFormatter::class => [[]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [[]],
            ExceptionMatchTargetFormatter::class.'<'.LogicException::class.',string>' => [[]],
            ExceptionMatchTargetFormatter::class.'<'.RuntimeException::class.',int>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->materializationPass->process($container);

        self::assertSame($initialTags + [
            ExceptionMatchTargetFormatter::class.'<*,string>' => [[]],
            ExceptionMatchTargetFormatter::class.'<*,int>' => [[]],
        ], $formatterDefinition->getTags());
    }

    public function testQualifiedFormatterTagAttributesAreCopied(): void
    {
        $formatterDefinition = $this->formatterDefinition($initialTags = [
            ExceptionMatchTargetFormatter::class => [[]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [$attributes = [
                'id' => 'custom',
            ]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->materializationPass->process($container);

        self::assertSame($initialTags + [
            ExceptionMatchTargetFormatter::class.'<*,string>' => [$attributes],
        ], $formatterDefinition->getTags());
    }

    public function testFormatterClassGenericNameUnionServiceIsRegistered(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchTargetFormatter::class => [[]],
            ExceptionMatchTargetFormatter::class.'<'.LogicException::class.',string>' => [[]],
            ExceptionMatchTargetFormatter::class.'<'.RuntimeException::class.',int>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->materializationPass->process($container);

        $formatterClassNameUnionDefinition = $container->getDefinition('formatter.formatterClassNameUnion');

        self::assertSame(ExceptionMatchFormatterGenericClassNameIntersection::class, $formatterClassNameUnionDefinition->getClass());
        self::assertFalse($formatterClassNameUnionDefinition->isPublic());

        /** @var list<Definition> $classNameDefinitions */
        [$classNameDefinitions] = $formatterClassNameUnionDefinition->getArguments();

        self::assertSame([
            [ExceptionMatchFormatterGenericClassName::class, [LogicException::class, 'string']],
            [ExceptionMatchFormatterGenericClassName::class, [RuntimeException::class, 'int']],
        ], array_map(static fn(Definition $definition): array => [$definition->getClass(), $definition->getArguments()], $classNameDefinitions));

        self::assertSame([
            ExceptionMatchFormatterGenericClassNameIntersection::class => [[
                'id' => 'formatter',
            ]],
        ], $formatterClassNameUnionDefinition->getTags());
    }

    public function testFormatterClassGenericNameUnionServiceIsTaggedWithExplicitlyProvidedFormatterId(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchTargetFormatter::class => [[
                'id' => 'custom',
            ]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->materializationPass->process($container);

        self::assertSame([
            ExceptionMatchFormatterGenericClassNameIntersection::class => [[
                'id' => 'custom',
            ]],
        ], $container->getDefinition('formatter.formatterClassNameUnion')->getTags());
    }

    public function testMalformedQualifiedFormatterTagIsRejected(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchTargetFormatter::class => [[]],
            ExceptionMatchTargetFormatter::class.'<string>' => [[]],
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Generic type "'.ExceptionMatchTargetFormatter::class.'<string>" must match "'.ExceptionMatchTargetFormatter::class.'<TException,TResult>" format.');

        $this->materializationPass->process($container);
    }

    public function testFormatterDefinitionWithoutQualifiedFormatterTagIsRejected(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            ExceptionMatchTargetFormatter::class => [[]],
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
        $definition = new Definition(ExceptionMatchTargetFormatter::class);

        $definition->setTags($tags);

        return $definition;
    }
}
