<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Css\Engine;

use Symfony\UX\Css\Engine\Css\AtRule;
use Symfony\UX\Css\Engine\Css\Container;
use Symfony\UX\Css\Engine\Css\Declaration;
use Symfony\UX\Css\Engine\Css\Node;
use Symfony\UX\Css\Engine\Css\Root;

/**
 * Removes from the tokens layer the CSS variables that nothing uses.
 *
 * A variable is in use when another layer, a token in use or the code of the application reads it.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class TokenPruner
{
    /**
     * @return list<string> the CSS variables this code names, like `--colors-primary`, without the escaping of CSS
     */
    public static function findVariables(string $code): array
    {
        if (!str_contains($code, '--')) {
            return [];
        }

        // JavaScript names "--spacing-1\.5" without the backslash, so a dot followed by a word character is part of the name
        preg_match_all('/--(?:[\w-]|\\\\.|\.(?=\w))+/', $code, $matches);

        return array_map(self::unescape(...), $matches[0]);
    }

    /**
     * @param list<string> $usedVariables the CSS variables the code of the application names
     */
    public static function prune(Root $root, array $usedVariables): void
    {
        $layer = null;
        $css = '';
        foreach ($root->nodes as $node) {
            if ($node instanceof AtRule && 'layer' === $node->name && 'tokens' === $node->params) {
                $layer = $node;
            } else {
                $css .= $node->toCompactString();
            }
        }
        if (null === $layer) {
            return;
        }

        $declarations = [];
        $layer->walk(static function (Node $node) use (&$declarations): void {
            if ($node instanceof Declaration && str_starts_with($node->property, '--')) {
                $declarations[self::unescape($node->property)][] = $node;
            }
        });

        $used = [];
        $queue = [...$usedVariables, ...self::findVariables($css)];
        while ([] !== $queue) {
            $variable = array_pop($queue);
            if (isset($used[$variable])) {
                continue;
            }
            $used[$variable] = true;

            foreach ($declarations[$variable] ?? [] as $declaration) {
                array_push($queue, ...self::findVariables($declaration->value));
            }
        }

        foreach (array_diff_key($declarations, $used) as $unused) {
            foreach ($unused as $declaration) {
                self::remove($declaration);
            }
        }
    }

    private static function unescape(string $name): string
    {
        return str_contains($name, '\\') ? preg_replace('/\\\\(.)/', '$1', $name) : $name;
    }

    private static function remove(Node $node): void
    {
        $parent = $node->parent;
        $node->remove();

        if ($parent instanceof Container && !$parent instanceof Root && [] === $parent->nodes) {
            self::remove($parent);
        }
    }
}
