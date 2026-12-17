<?php

use Composer\InstalledVersions;

if (version_compare(InstalledVersions::getVersion('phpunit/phpunit'), '11.1', '<')) {
    require __DIR__.'/PHPUnitCoversMethod.stub.php';
}
