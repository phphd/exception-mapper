<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Upgrade;

use Composer\InstalledVersions;
use LogicException;

use function sprintf;
use function version_compare;

/** @api */
final class ExceptionMapperSet
{
    private const TARGET_VERSION = 2;

    public function __construct(string $version)
    {
        $rectorVersion = InstalledVersions::getVersion('rector/rector') ?? '0';

        if (version_compare($rectorVersion, '2.0', '<')
            || version_compare($rectorVersion, '3.0', '>=')) {
            throw new LogicException(sprintf('Version %s of rector is not supported by this version of library', $rectorVersion));
        }

        if (1 < $this->versionJump($version)) {
            throw new LogicException(sprintf(
                'Upgrade from version %s to %d.x jumps over more than one major version. Upgrade to %d.x first',
                $version,
                self::TARGET_VERSION,
                self::TARGET_VERSION - 1,
            ));
        }
    }

    private function versionJump(string $version): int
    {
        return self::TARGET_VERSION - (int)$version;
    }

    public static function fromVersion(string $version): self
    {
        return new self($version);
    }

    public function getConfig(): string
    {
        return __DIR__.'/2.x.php';
    }
}
