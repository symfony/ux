<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens\Dumper;

use Symfony\UX\DesignTokens\ResolvedTokens;

/**
 * Writes resolved tokens in one format of the ux:design-tokens:export command.
 *
 * Register an implementation with {@see \Symfony\UX\DesignTokens\Attribute\AsDesignTokensDumper}.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
interface DumperInterface
{
    /**
     * @param array<string, mixed> $options options this format defines, such as {@see CssDumper::PREFIX}
     *
     * @return string the complete file contents, including any trailing newline
     */
    public function dump(ResolvedTokens $tokens, array $options = []): string;
}
