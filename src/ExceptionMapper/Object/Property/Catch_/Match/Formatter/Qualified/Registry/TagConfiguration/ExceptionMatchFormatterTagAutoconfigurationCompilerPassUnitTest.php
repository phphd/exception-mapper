<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagConfiguration;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Throwable;

/** @internal */
#[CoversClass(Registry\TagConfiguration\ExceptionMatchFormatterTagAutoconfigurationCompilerPass::class)]
#[CoversClass(Registry\ExceptionMatchFormatterServiceDefinition::class)]
#[CoversClass(Registry\ExceptionMatchFormatterGenericClassName::class)]
final class ExceptionMatchFormatterTagAutoconfigurationCompilerPassUnitTest extends TestCase
{
    private ExceptionMatchFormatterTagAutoconfigurationCompilerPass $autoconfigurationPass;

    protected function setUp(): void
    {
        parent::setUp();

        $this->autoconfigurationPass = new ExceptionMatchFormatterTagAutoconfigurationCompilerPass();
    }

    public function testFormatterDefinitionRegisteredUnderQualifiedFormatterClassNameIsTagged(): void
    {
        $formatterDefinition = $this->formatterDefinition();

        $container = new ContainerBuilder();
        $container->setDefinition(ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>', $formatterDefinition);

        $this->autoconfigurationPass->process($container);

        self::assertSame([
            ExceptionMatchTargetFormatter::class => [[]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [[]],
        ], $formatterDefinition->getTags());
    }

    public function testFormatterDefinitionAliasedUnderQualifiedFormatterClassNameIsTagged(): void
    {
        $formatterDefinition = $this->formatterDefinition();

        $container = new ContainerBuilder();
        $container->setDefinition('formatter', $formatterDefinition);
        $container->setAlias('formatter_alias', 'formatter');
        $container->setAlias(ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>', 'formatter_alias');

        $this->autoconfigurationPass->process($container);

        self::assertSame([
            ExceptionMatchTargetFormatter::class => [[]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [[]],
        ], $formatterDefinition->getTags());
    }

    public function testSourceFormatterDefinitionTagAttributesAreCopied(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            'id' => 'custom',
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition(ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>', $formatterDefinition);

        $this->autoconfigurationPass->process($container);

        self::assertSame([
            ExceptionMatchTargetFormatter::class => [[
                'id' => 'custom',
            ]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [[
                'id' => 'custom',
            ]],
        ], $formatterDefinition->getTags());
    }

    public function testPreExistingQualifiedFormatterTagIsNotOverwritten(): void
    {
        $formatterDefinition = $this->formatterDefinition([
            'id' => 'custom',
        ]);
        $formatterDefinition->addTag(ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>', [
            'priority' => 10,
        ]);

        $container = new ContainerBuilder();
        $container->setDefinition(ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>', $formatterDefinition);

        $this->autoconfigurationPass->process($container);

        self::assertSame([
            ExceptionMatchTargetFormatter::class => [[
                'id' => 'custom',
            ]],
            ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>' => [[
                'priority' => 10,
            ]],
        ], $formatterDefinition->getTags());
    }

    public function testNonAutoconfiguredFormatterIsNotTagged(): void
    {
        $formatterDefinition = $this->formatterDefinition(isAutoconfigured: false);

        $container = new ContainerBuilder();
        $container->setDefinition(ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string>', $formatterDefinition);

        $this->autoconfigurationPass->process($container);

        self::assertSame([
            ExceptionMatchTargetFormatter::class => [[]],
        ], $formatterDefinition->getTags());
    }

    public function testFormatterDefinitionRegisteredUnderUnqualifiedBaseClassNameIdIsSkipped(): void
    {
        $formatterDefinition = $this->formatterDefinition();

        $container = new ContainerBuilder();
        $container->setDefinition(ExceptionMatchTargetFormatter::class, $formatterDefinition);

        $this->autoconfigurationPass->process($container);

        self::assertSame([
            ExceptionMatchTargetFormatter::class => [[]],
        ], $formatterDefinition->getTags());
    }

    public function testFormatterDefinitionRegisteredUnderBaseClassNamePrefixedIdIsSkipped(): void
    {
        $formatterDefinition = $this->formatterDefinition();

        $container = new ContainerBuilder();
        $container->setDefinition(ExceptionMatchTargetFormatter::class.'Factory', $formatterDefinition);

        $this->autoconfigurationPass->process($container);

        self::assertSame([
            ExceptionMatchTargetFormatter::class => [[]],
        ], $formatterDefinition->getTags());
    }

    #[DataProvider('malformedGenericFormatterServiceClassNamesIds')]
    public function testMalformedGenericFormatterServiceClassNameIdRegisteredDefinitionIsRejected(string $malformedGenericFormatterId): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition($malformedGenericFormatterId, $this->formatterDefinition());

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Generic type "'.$malformedGenericFormatterId.'" must match "'.ExceptionMatchTargetFormatter::class.'<TException,TResult>" format.');

        $this->autoconfigurationPass->process($container);
    }

    /** @return iterable<string,array{string}> */
    public static function malformedGenericFormatterServiceClassNamesIds(): iterable
    {
        yield 'one argument' => [ExceptionMatchTargetFormatter::class.'<string>'];

        yield 'three arguments' => [ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string,string>'];

        yield 'empty argument' => [ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',>'];

        yield 'nested argument' => [ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',list<string>>'];

        yield 'whitespace' => [ExceptionMatchTargetFormatter::class.'<'.Throwable::class.', string>'];

        yield 'unclosed' => [ExceptionMatchTargetFormatter::class.'<'.Throwable::class.',string'];
    }

    /** @param array<string,string> $tagAttributes */
    private function formatterDefinition(array $tagAttributes = [], bool $isAutoconfigured = true): Definition
    {
        $definition = new Definition(ExceptionMatchTargetFormatter::class);
        $definition
            ->setAutoconfigured(autoconfigured: $isAutoconfigured)
            ->addTag(ExceptionMatchTargetFormatter::class, $tagAttributes)
        ;

        return $definition;
    }
}
