<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Connector\Symfony;

use Closure;
use Composer\InstalledVersions;
use Exception;
use LogicException;
use PhPhD\ExceptionMapper\FaultTolerant\FaultTolerantExceptionMapperDecorationCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Autoload\ConstantsAutoloadingCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Registry\ExceptionMatchFormatServicesTagCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagConfiguration\ExceptionMatchFormatterTagAutoconfigurationCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\TagMaterialization\ExceptionMatchFormatterGenericClassNameRegistrationCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\Target\ExceptionMatchTargetFormatterRegistrationCompilerPass;
use PhPhD\ExceptionToolkit\Bundle\DependencyInjection\PhdExceptionToolkitExtension;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\Compiler\ResolveChildDefinitionsPass;
use Symfony\Component\DependencyInjection\Compiler\ResolveDecoratorStackPass;
use Symfony\Component\DependencyInjection\Compiler\ResolveInstanceofConditionalsPass;
use Symfony\Component\DependencyInjection\Compiler\ServiceLocatorTagPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\AbstractExtension;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Loader\Configurator\ServiceConfigurator;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface as MessengerMiddlewareInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

use function array_keys;
use function array_map;
use function interface_exists;
use function sprintf;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use function version_compare;

/** @api */
final class PhdExceptionMapperExtension extends AbstractExtension implements CompilerPassInterface
{
    public const ALIAS = 'phd_exception_mapper';

    public const LOGGER_CHANNEL_TAG = [
        'channel' => 'phd_exception_mapper',
    ];

    private readonly bool $nativeProxiesAllowed;

    public function __construct(
        /** Pass true if proxies are dumped. */
        private readonly bool $generatedProxiesAllowed = false,
        bool $nativeProxiesAllowed = true,
    ) {
        $this->nativeProxiesAllowed = $nativeProxiesAllowed && self::nativeProxiesAreSupported();
    }

    /**
     * @param array<string,mixed> $parameters required by {@see \Symfony\Component\DependencyInjection\Extension\ExtensionTrait::executeConfiguratorCallback()}:
     *                                        - kernel.environment
     *                                        - kernel.build_dir
     *                                        - kernel.debug: FALSE makes the failing mappers to report to `logger` instead of throwing
     */
    public function getContainer(array $parameters): ContainerBuilder
    {
        $container = new ContainerBuilder();

        $container->setResourceTracking(track: false);
        $container->getCompilerPassConfig()->setBeforeOptimizationPasses([]);
        $container->getCompilerPassConfig()->setOptimizationPasses([]);
        $container->getCompilerPassConfig()->setRemovingPasses([]);
        $container->getCompilerPassConfig()->setAfterRemovingPasses([]);

        array_map($container->setParameter(...), array_keys($parameters), $parameters); // @phpstan-ignore argument.type

        $this->configureContainer($container);

        return $container;
    }

    /** @internal PhPhD */
    public function configureContainer(ContainerBuilder $container): void
    {
        $container->registerExtension($this);
        $container->loadFromExtension($this->getAlias());

        foreach (self::beforeOptimizationPasses() as $pass => $priority) {
            $container->addCompilerPass($pass, PassConfig::TYPE_BEFORE_OPTIMIZATION, $priority);
        }

        $container->addCompilerPass($this, PassConfig::TYPE_BEFORE_OPTIMIZATION, -1000);

        foreach (self::optimizationPasses() as $pass => $priority) {
            $container->addCompilerPass($pass, PassConfig::TYPE_OPTIMIZE, $priority);
        }

        (new PhdExceptionToolkitExtension())->configureContainer($container);
    }

    /**
     * @internal
     *
     * @return iterable<CompilerPassInterface,int>
     */
    public static function beforeOptimizationPasses(): iterable
    {
        yield new ResolveInstanceofConditionalsPass() => 100;

        yield new FaultTolerantExceptionMapperDecorationCompilerPass() => FaultTolerantExceptionMapperDecorationCompilerPass::PRIORITY;

        yield new ExceptionMatchTargetFormatterRegistrationCompilerPass() => ExceptionMatchTargetFormatterRegistrationCompilerPass::PRIORITY;

        yield new ExceptionMatchFormatterTagAutoconfigurationCompilerPass() => ExceptionMatchFormatterTagAutoconfigurationCompilerPass::PRIORITY;

        yield new ConstantsAutoloadingCompilerPass() => ConstantsAutoloadingCompilerPass::PRIORITY;
    }

    /**
     * @internal
     *
     * @return iterable<CompilerPassInterface,int>
     */
    public static function optimizationPasses(): iterable
    {
        yield new ExceptionMatchFormatterGenericClassNameRegistrationCompilerPass() => ExceptionMatchFormatterGenericClassNameRegistrationCompilerPass::PRIORITY;

        yield new ExceptionMatchFormatServicesTagCompilerPass() => ExceptionMatchFormatServicesTagCompilerPass::PRIORITY;

        yield new ResolveDecoratorStackPass() => 0;

        yield new ResolveChildDefinitionsPass() => 0;

        yield new ServiceLocatorTagPass() => 0;
    }

    /**
     * @param array<array-key,mixed> $config
     *
     * @throws Exception
     */
    public function loadExtension(array $config, ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        $container->set(self::class, $this);
        $container->setParameter('phd_exception_mapper.validator_available', interface_exists(ValidatorInterface::class));
        $container->setParameter('phd_exception_mapper.messenger_available', interface_exists(MessengerMiddlewareInterface::class));

        $configurator->import(__DIR__.'/../../**/services.php');

        $container->set(self::class, null);
        $container->setParameter('phd_exception_mapper.validator_available', null);
        $container->setParameter('phd_exception_mapper.messenger_available', null);
    }

    /** @override */
    public function getAlias(): string
    {
        return self::ALIAS;
    }

    public function process(ContainerBuilder $container): void
    {
        $this->wireTranslatorDependency($container);
        $this->failOnUnresolvedBackwardCompatibilityBreaks($container);
    }

    /** For those services that are better to be lazy. */
    public function hintLazy(?string $interface = null): bool|string
    {
        if (null === $interface) {
            // Service alias: the interface is specified in definition;
            // only generated proxies allow it.
            return $this->generatedProxiesAllowed;
        }

        if (!$this->generatedProxiesAllowed && !$this->nativeProxiesAllowed) {
            return false;
        }

        return $this->lazyProxy($interface);
    }

    /** @codeCoverageIgnore - A pre-PHP8.4 path is covered by other CI runs */
    public function lazyProxy(string $interface): bool|string
    {
        if (!$this->nativeProxiesAllowed) {
            return $interface; // Interface-Proxying by means of Symfony
        }

        // Returning true so that Symfony decides proxy on the actual class name instead of interface:
        // Interface proxying can't use native capabilities yet.
        return true;
    }

    /** @internal */
    public static function isFaultTolerantMode(ContainerBuilder $container): bool
    {
        return self::isDebugDisabled($container);
    }

    /** @internal */
    public static function isDebugDisabled(ContainerBuilder $container): bool
    {
        return $container->hasParameter('kernel.debug') && !self::isDebugEnabled($container);
    }

    /** @internal */
    public static function isDebugEnabled(ContainerBuilder $container): bool
    {
        return $container->hasParameter('kernel.debug') && true === $container->getParameter('kernel.debug');
    }

    /** @internal */
    public static function nativeProxiesAreSupported(): bool
    {
        return \PHP_VERSION_ID >= 80400
            && version_compare(
                InstalledVersions::getVersion('symfony/dependency-injection') ?? '0',
                '7.3',
                '>=',
            );
    }

    private function wireTranslatorDependency(ContainerBuilder $container): void
    {
        if ($container->has('translator')) {
            return;
        }

        $container->removeDefinition('phd_exception_mapper.translator');
        $container->getParameterBag()
            ->remove('phd_exception_mapper.translation_domain')
        ;
    }

    private function failOnUnresolvedBackwardCompatibilityBreaks(ContainerBuilder $container): void
    {
        if ($container->has($id = 'phd_exceptional_validation.translator')) {
            throw new LogicException(sprintf(
                'Translator service %s is not available anymore. Please use %s instead.',
                $id,
                'phd_exception_mapper.translator',
            ));
        }

        if ($container->hasParameter('phd_exceptional_validation.translation_domain')) {
            throw new LogicException(sprintf(
                'Parameter %s is not available anymore. Please use %s instead.',
                'phd_exceptional_validation.translation_domain',
                'phd_exception_mapper.translation_domain',
            ));
        }

        if ($container->has($id = 'phd_exceptional_validation.exception_unwrapper')) {
            throw new LogicException(sprintf(
                'Service %s is not available anymore. Please use %s instead.',
                $id,
                'phd_exception_mapper.exception_unwrapper',
            ));
        }
    }
}

/**
 * @internal
 *
 * @return Closure(ServiceConfigurator): ServiceConfigurator
 */
function aliasTo(string $referenceId): Closure
{
    return static fn(ServiceConfigurator $alias): ServiceConfigurator => $alias
        ->share(shared: false)
        ->factory('current')
        ->args([[service($referenceId)]])
    ;
}
