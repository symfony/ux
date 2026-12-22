<?php

/**
 * Updates the composer.json files to use the local version of the Symfony UX packages.
 */

require __DIR__.'/../vendor/autoload.php';

use Symfony\Component\Finder\Finder;

$finder = (new Finder())
    ->in([__DIR__.'/../src/*/', __DIR__.'/../src/*/src/Bridge/*/', __DIR__.'/../apps/*/'])
    ->depth(0)
    ->name('composer.json')
;

// 1. Find all UX packages
$uxPackages = [];
foreach ($finder as $composerFile) {
    $json = file_get_contents($composerFile->getPathname());
    if (null === $packageData = json_decode($json, true)) {
        passthru(sprintf('composer validate %s', $composerFile->getPathname()));
        exit(1);
    }

    if (str_starts_with($composerFile->getPathname(), __DIR__ . '/../src/')) {
        $packageName = $packageData['name'];

        $uxPackages[$packageName] = [
            'path' => realpath($composerFile->getPath()),
            'requires' => array_keys($packageData['require'] ?? []),
        ];
    }
}

// 2. Update all composer.json files from the repository, to use the local version of the UX packages
foreach ($finder as $composerFile) {
    $json = file_get_contents($composerFile->getPathname());
    if (null === $packageData = json_decode($json, true)) {
        passthru(sprintf('composer validate %s', $composerFile->getPathname()));
        exit(1);
    }

    $repositories = $packageData['repositories'] ?? [];

    // Composer only reads the "repositories" and the stability flags of the root package
    $queue = array_keys(($packageData['require'] ?? []) + ($packageData['require-dev'] ?? []));
    while (null !== $requiredName = array_shift($queue)) {
        foreach ($uxPackages[$requiredName]['requires'] ?? [] as $transitiveName) {
            if (isset($uxPackages[$transitiveName]) && !isset($packageData['require'][$transitiveName]) && !isset($packageData['require-dev'][$transitiveName])) {
                $packageData['require-dev'][$transitiveName] = '@dev';
                $queue[] = $transitiveName;
            }
        }
    }

    foreach ($uxPackages as $packageName => $packageInfo) {
        if (isset($packageData['require'][$packageName])
            || isset($packageData['require-dev'][$packageName])
        ) {
            $repositories[] = [
                'type' => 'path',
                'url' => $packageInfo['path'],
            ];
            $key = isset($packageData['require'][$packageName]) ? 'require' : 'require-dev';
            $packageData[$key][$packageName] = '@dev';
        }
    }

    if ($repositories) {
        $packageData['repositories'] = $repositories;
    }

    $json = json_encode($packageData, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE);
    file_put_contents($composerFile->getPathname(), $json."\n");
}
