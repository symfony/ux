<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Breadcrumb;

use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;

/**
 * @internal
 *
 * @author Romain Monteil <monteil.romain@gmail.com>
 */
final class ReferencedArguments
{
    /**
     * Keeps only the arguments a crumb expression or label placeholder actually names, so the trail does not pin the whole argument list (notably the Request) into the request attributes until render time.
     *
     * A superset is harmless. Over-keeping a name never breaks evaluation, whereas dropping a referenced one would.
     *
     * @param list<Breadcrumb>     $crumbs
     * @param array<string, mixed> $arguments
     *
     * @return array<string, mixed>
     */
    public static function select(array $crumbs, array $arguments): array
    {
        if ([] === $crumbs || [] === $arguments) {
            return [];
        }

        $referenced = [];
        foreach ($crumbs as $crumb) {
            if (false !== $crumb->translationDomain) {
                foreach (LabelPattern::arguments($crumb->label) as $name) {
                    $referenced[$name] = true;
                }
            }

            // Spreading the string keys would let a translation parameter replace the URL parameter of the same name.
            foreach ([...array_values($crumb->parameters), ...array_values($crumb->translationParameters)] as $expression) {
                // The name pattern of the ExpressionLanguage lexer.
                if ($expression instanceof Expression && preg_match_all('/[a-zA-Z_\x7f-\xff][a-zA-Z0-9_\x7f-\xff]*/', (string) $expression, $matches)) {
                    foreach ($matches[0] as $name) {
                        $referenced[$name] = true;
                    }
                }
            }
        }

        return array_intersect_key($arguments, $referenced);
    }
}
