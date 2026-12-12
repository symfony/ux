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

use Symfony\UX\DesignTokens\Exception\InvalidArgumentException;
use Symfony\UX\DesignTokens\ResolvedTokens;
use Symfony\UX\DesignTokens\Token\ShadowToken;
use Symfony\UX\DesignTokens\Token\TokenFactory;
use Symfony\UX\DesignTokens\Token\TokenInterface;
use Symfony\UX\DesignTokens\TokenPath;

/**
 * Writes tokens as CSS custom properties.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
final class CssDumper implements DumperInterface
{
    /** Option: the prefix of the CSS custom properties, replacing the one given to the constructor. */
    public const PREFIX = 'prefix';

    /** @var array<string, array<string, array{string, string}>> */
    private const MEMBERS = [
        'typography' => [
            'fontFamily' => ['font-family', 'fontFamily'],
            'fontSize' => ['font-size', 'dimension'],
            'fontWeight' => ['font-weight', 'fontWeight'],
            'letterSpacing' => ['letter-spacing', 'dimension'],
            'lineHeight' => ['line-height', 'number'],
        ],
        'border' => [
            'color' => ['color', 'color'],
            'width' => ['width', 'dimension'],
            'style' => ['style', 'strokeStyle'],
        ],
        'transition' => [
            'duration' => ['duration', 'duration'],
            'timingFunction' => ['timing-function', 'cubicBezier'],
            'delay' => ['delay', 'duration'],
        ],
        'shadow' => [
            'color' => ['color', 'color'],
            'offsetX' => ['offset-x', 'dimension'],
            'offsetY' => ['offset-y', 'dimension'],
            'blur' => ['blur', 'dimension'],
            'spread' => ['spread', 'dimension'],
        ],
    ];

    public function __construct(private readonly ?string $prefix = null)
    {
        if (null !== $prefix) {
            TokenPath::validateCssPrefix($prefix);
        }
    }

    /**
     * Writes every token as a custom property of :root.
     */
    public function dump(ResolvedTokens $tokens, array $options = []): string
    {
        return $this->root($this->variables($tokens, $this->resolvePrefix($options)));
    }

    /**
     * Writes the light tokens to :root, and the dark tokens that differ for
     * prefers-color-scheme: dark and [data-theme="dark"]; [data-theme="light"] keeps the light ones.
     *
     * @param array<string, mixed> $options
     */
    public function dumpColorSchemes(ResolvedTokens $light, ResolvedTokens $dark, array $options = []): string
    {
        $prefix = $this->resolvePrefix($options);
        $lightVariables = $this->variables($light, $prefix);
        $css = $this->root($lightVariables);

        $changes = [];
        foreach ($this->variables($dark, $prefix) as $cssVarName => [$cssValue]) {
            if (($lightVariables[$cssVarName][0] ?? null) !== $cssValue) {
                $changes[] = \sprintf('%s: %s;', $cssVarName, $cssValue);
            }
        }
        if ([] === $changes) {
            return $css;
        }

        return $css."\n\n"
            ."@media (prefers-color-scheme: dark) {\n"
            .'  :root:not([data-theme="light"]):not([data-theme="dark"]) {'."\n    ".implode("\n    ", $changes)."\n  }\n}\n\n"
            .':root[data-theme="dark"] {'."\n  ".implode("\n  ", $changes)."\n}";
    }

    /** @param array<string, mixed> $options */
    private function resolvePrefix(array $options): ?string
    {
        $prefix = $options[self::PREFIX] ?? $this->prefix;
        if (null === $prefix) {
            return null;
        }
        if (!\is_string($prefix)) {
            throw new InvalidArgumentException('The CSS prefix must be a string.');
        }
        TokenPath::validateCssPrefix($prefix);

        return $prefix;
    }

    /** @param array<string, array{string, TokenInterface|string}> $variables */
    private function root(array $variables): string
    {
        $atProperties = [];
        $rootVars = [':root {'];

        foreach ($variables as $cssVarName => [$cssValue, $subValue]) {
            $syntax = $this->detectSyntax($subValue);

            if (null !== $syntax) {
                $atProperties[] = \sprintf(
                    "@property %s { syntax: '%s'; inherits: true; initial-value: %s; }",
                    $cssVarName,
                    $syntax,
                    $cssValue,
                );
            }

            $rootVars[] = \sprintf('  %s: %s;', $cssVarName, $cssValue);
        }

        $rootVars[] = '}';

        return implode("\n", $atProperties)."\n\n".implode("\n", $rootVars);
    }

    /** @return array<string, array{string, TokenInterface|string}> */
    private function variables(ResolvedTokens $tokens, ?string $prefix): array
    {
        $variables = [];
        $generatedNames = [];

        foreach ($tokens as $name => $token) {
            foreach ($this->unrollToken($name, $token) as $subName => $subValue) {
                $cssVarName = TokenPath::toCssVariable($subName, $prefix);
                if (isset($generatedNames[$cssVarName]) && $generatedNames[$cssVarName] !== $subName) {
                    throw new InvalidArgumentException(\sprintf('Design token paths "%s" and "%s" generate the same CSS custom property "%s".', $generatedNames[$cssVarName], $subName, $cssVarName));
                }
                $generatedNames[$cssVarName] = $subName;
                $variables[$cssVarName] = [(string) $subValue, $subValue];
            }
        }

        return $variables;
    }

    /** @return iterable<string, TokenInterface|string> */
    private function unrollToken(string $name, TokenInterface $token): iterable
    {
        yield $name => $token;

        if ($token instanceof ShadowToken) {
            yield from self::unrollShadow($name, $token);

            return;
        }

        $members = self::MEMBERS[$token->getType()] ?? null;
        if (null === $members) {
            return;
        }

        $value = $token->getValue();
        if (!\is_array($value)) {
            return;
        }

        foreach ($members as $key => [$suffix, $type]) {
            if (isset($value[$key])) {
                yield "$name-$suffix" => TokenFactory::project($type, $value[$key]);
            }
        }
    }

    /** @return iterable<string, string> */
    private static function unrollShadow(string $name, ShadowToken $token): iterable
    {
        $value = $token->getValue();
        $layers = isset($value['color']) ? [$value] : array_values($value);

        foreach ($layers as $index => $layer) {
            if (!\is_array($layer)) {
                continue;
            }
            $prefix = 1 === \count($layers) ? $name : $name.'-'.($index + 1);

            foreach (self::MEMBERS['shadow'] as $key => [$suffix, $type]) {
                if (isset($layer[$key])) {
                    yield "$prefix-$suffix" => TokenFactory::project($type, $layer[$key]);
                }
            }
        }
    }

    private function detectSyntax(mixed $value): ?string
    {
        if ($value instanceof TokenInterface) {
            return match ($value->getType()) {
                'color' => '<color>',
                'dimension' => \is_array($dimension = $value->getValue()) && 'px' === ($dimension['unit'] ?? null) ? '<length>' : null,
                'duration' => '<time>',
                'number' => '<number>',
                default => null,
            };
        }

        if (!\is_scalar($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return '<number>';
        }

        $str = (string) $value;

        // An initial-value must not depend on the font size, so rem and em get no rule.
        if (preg_match('/^[+-]?(?:\d+(?:\.\d+)?|\.\d+)(px|vh|vw|vmin|vmax|cm|mm|in|pt|pc)$/', $str)) {
            return '<length>';
        }

        if (preg_match('/^[+-]?(?:\d+(?:\.\d+)?|\.\d+)%$/', $str)) {
            return '<percentage>';
        }

        return null;
    }
}
