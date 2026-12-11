<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\Twig;

use Symfony\Contracts\Service\ResetInterface;
use Symfony\UX\DesignTokens\CacheWarmer\StylesheetCache;
use Symfony\UX\DesignTokens\Dumper\ColorScheme;
use Symfony\UX\DesignTokens\Dumper\CssDumper;
use Symfony\UX\DesignTokens\Exception\TokenNotFoundException;
use Symfony\UX\DesignTokens\Token\TokenInterface;
use Symfony\UX\DesignTokens\TokenRegistryInterface;
use Twig\Extension\RuntimeExtensionInterface;

/**
 * @author Simon André <smn.andre@gmail.com>
 *
 * @internal
 */
final class DesignTokensRuntime implements RuntimeExtensionInterface, ResetInterface
{
    /** The stylesheet already looked up in this request; false before the first lookup. */
    private string|false|null $stylesheetContents = false;

    public function __construct(
        private readonly TokenRegistryInterface $tokenRegistry,
        private readonly ColorScheme $colorScheme = new ColorScheme(),
        private readonly ?StylesheetCache $stylesheets = null,
        private readonly CssDumper $css = new CssDumper('dt'),
    ) {
    }

    /**
     * @param array<string, string|int|float> $inputs
     *
     * @throws TokenNotFoundException when the path is not found
     */
    public function getToken(string $path, array $inputs = []): TokenInterface
    {
        return $this->tokenRegistry->get($path, $inputs);
    }

    /** @param array<string, string|int|float> $inputs */
    public function renderCss(array $inputs = []): string
    {
        $css = str_replace('<', '\\3C ', $this->css($inputs));

        return '<style>'."\n".$css."\n".'</style>';
    }

    public function reset(): void
    {
        $this->stylesheetContents = false;
    }

    /**
     * An inline tag never writes to the build directory, which may be read-only.
     *
     * @param array<string, string|int|float> $inputs
     */
    private function css(array $inputs): string
    {
        if ([] === $inputs) {
            if (false === $this->stylesheetContents) {
                $this->stylesheetContents = $this->stylesheets?->read();
            }
            if (null !== $this->stylesheetContents) {
                return $this->stylesheetContents;
            }
        }

        $contexts = $this->colorScheme->contexts($this->tokenRegistry->getModifiers(), $inputs);
        if (null === $contexts) {
            return $this->css->dump($this->tokenRegistry->resolve($inputs));
        }

        return $this->css->dumpColorSchemes($this->tokenRegistry->resolve($contexts[0]), $this->tokenRegistry->resolve($contexts[1]));
    }
}
