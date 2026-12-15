<?php

declare(strict_types=1);

namespace Psalm\SymfonyPsalmPlugin;

use Psalm\Plugin\PluginEntryPointInterface;
use Psalm\Plugin\RegistrationInterface;
use SimpleXMLElement;

/**
 * Psalm automatically enables its Symfony plugin when composer.json requires any symfony/* package (see loadLibraryPlugins).
 * The plugin's Psr\Container\ContainerInterface (TServices) stub then overrides our stubs/ContainerInterface.stub, which blows up.
 *
 * This class disables Symfony plugin.
 */
final class Plugin implements PluginEntryPointInterface
{
    public function __invoke(RegistrationInterface $registration, ?SimpleXMLElement $config = null): void
    {
    }
}
