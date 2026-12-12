<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\CacheWarmer;

use Symfony\Component\Config\ConfigCacheInterface;
use Symfony\Component\Config\Resource\FileResource;
use Symfony\Component\Config\Resource\ReflectionClassResource;
use Symfony\Component\Config\Resource\SelfCheckingResourceChecker;
use Symfony\Component\Config\ResourceCheckerConfigCache;
use Symfony\Component\Filesystem\Exception\IOExceptionInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\UX\DesignTokens\Dumper\ColorScheme;
use Symfony\UX\DesignTokens\Dumper\CssDumper;
use Symfony\UX\DesignTokens\ResolvedTokens;
use Symfony\UX\DesignTokens\Resolver\TokenResolverInterface;

/**
 * @author Simon André <smn.andre@gmail.com>
 *
 * @internal
 */
final class StylesheetCache
{
    public const STYLESHEET = 'tokens.css';

    private const STAMP = 'ux_design_tokens/stylesheet';

    /**
     * @param string                          $dumpDir       where the stylesheet is written, for AssetMapper, bundlers and editors to read
     * @param string                          $buildDir      where the hash of the written stylesheet is kept, next to the resources it depends on
     * @param array<string, string|int|float> $defaultInputs
     * @param string                          $fingerprint   identifies the configuration the stylesheet depends on
     */
    public function __construct(
        private readonly TokenResolverInterface $resolver,
        private readonly CssDumper $css,
        private readonly string $dumpDir,
        private readonly string $buildDir,
        private readonly array $defaultInputs = [],
        private readonly ColorScheme $colorScheme = new ColorScheme(),
        private readonly bool $debug = false,
        private readonly string $fingerprint = '',
    ) {
    }

    /** Path of the up-to-date stylesheet, written when missing or stale. */
    public function path(): string
    {
        $stylesheet = $this->dumpDir.'/'.self::STYLESHEET;
        $stamp = $this->stamp();
        if ($stamp->isFresh() && is_file($stylesheet) && hash_file('xxh128', $stylesheet) === file_get_contents($stamp->getPath())) {
            return $stylesheet;
        }

        [$css, $documents] = $this->render();
        $hash = hash('xxh128', $css);
        // A bundler in watch mode rebuilds every time the file is written.
        if (!is_file($stylesheet) || $hash !== hash_file('xxh128', $stylesheet)) {
            new Filesystem()->dumpFile($stylesheet, $css);
        }

        $resources = [new ConfigurationResource($this->fingerprint), new ReflectionClassResource(new \ReflectionClass($this->css))];
        foreach ($documents as $document) {
            if (is_file($document)) {
                $resources[] = new FileResource($document);
            }
        }
        $stamp->write($hash, $resources);

        return $stylesheet;
    }

    /** The stylesheet contents when up to date, without writing anything. */
    public function read(): ?string
    {
        $stamp = $this->stamp();
        if (!$stamp->isFresh()) {
            return null;
        }

        $filesystem = new Filesystem();
        try {
            $css = $filesystem->readFile($this->dumpDir.'/'.self::STYLESHEET);

            return hash('xxh128', $css) === $filesystem->readFile($stamp->getPath()) ? $css : null;
        } catch (IOExceptionInterface) {
            return null;
        }
    }

    /**
     * The dump directory is shared by every environment and open to other tools,
     * so the stamp holds the hash of the stylesheet this environment wrote.
     */
    private function stamp(): ConfigCacheInterface
    {
        $checkers = $this->debug ? [new SelfCheckingResourceChecker(), new ConfigurationResource($this->fingerprint)] : [];

        return new ResourceCheckerConfigCache($this->buildDir.'/'.self::STAMP, $checkers);
    }

    /** @return array{string, list<string>} */
    private function render(): array
    {
        $contexts = $this->colorScheme->contexts($this->resolver->getModifiers(), $this->defaultInputs);
        if (null === $contexts) {
            $resolution = $this->resolver->resolve($this->defaultInputs);

            return [$this->css->dump(new ResolvedTokens($resolution->getTokens(), $this->defaultInputs)), $resolution->getDocuments()];
        }

        $light = $this->resolver->resolve($contexts[0]);
        $dark = $this->resolver->resolve($contexts[1]);

        return [
            $this->css->dumpColorSchemes(new ResolvedTokens($light->getTokens(), $contexts[0]), new ResolvedTokens($dark->getTokens(), $contexts[1])),
            array_values(array_unique([...$light->getDocuments(), ...$dark->getDocuments()])),
        ];
    }
}
