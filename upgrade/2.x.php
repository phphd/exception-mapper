<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $sourceFiles = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__.'/../src', FilesystemIterator::SKIP_DOTS));

    /** @var SplFileInfo $upgradeFile */
    foreach (new RegexIterator($sourceFiles, '/\.upgrade\.php$/') as $upgradeFile) {
        $rectorConfig->import($upgradeFile->getPathname());
    }
};
