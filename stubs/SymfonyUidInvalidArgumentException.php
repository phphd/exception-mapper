<?php

use Composer\InstalledVersions;

if (version_compare(InstalledVersions::getVersion('symfony/uid'), '8.1', '<')) {
    require __DIR__.'/conditional/SymfonyUidInvalidArgumentExceptionWithInvalidValue.php';
}
