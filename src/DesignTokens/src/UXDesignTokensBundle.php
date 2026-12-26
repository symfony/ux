<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens;

use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\Config\Resource\FileResource;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Filesystem\Exception\IOExceptionInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\UX\DesignTokens\Attribute\AsDesignTokensDumper;
use Symfony\UX\DesignTokens\Dumper\DumperInterface;
use Symfony\UX\DesignTokens\Exception\InvalidArgumentException;
use Symfony\UX\DesignTokens\Exception\LogicException;
use Symfony\UX\DesignTokens\Exception\RuntimeException;

/**
 * @author Simon André <smn.andre@gmail.com>
 */
final class UXDesignTokensBundle extends AbstractBundle
{
    public const ASSET_NAMESPACE = 'design-tokens';

    private const DUMP_DIRECTORY = '%kernel.project_dir%/var/design-tokens';

    protected string $extensionAlias = 'ux_design_tokens';

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->arrayNode('paths')
                    ->info('DTCG token files, merged in order.')
                    ->scalarPrototype()->cannotBeEmpty()->end()
                    ->defaultValue([])
                ->end()
                ->arrayNode('resolver')
                    ->info('A DTCG 2025.10 Resolver document and the contexts it selects by default.')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('path')
                            ->defaultNull()
                            ->cannotBeEmpty()
                            ->info('Path to a .resolver.json document.')
                        ->end()
                        ->arrayNode('inputs')
                            ->info('Context selected for each modifier, such as {scheme: dark}.')
                            ->normalizeKeys(false)
                            ->variablePrototype()
                                ->validate()
                                    ->ifTrue(static fn (mixed $value): bool => !\is_string($value) && !\is_int($value) && !\is_float($value))
                                    ->thenInvalid('Resolver input values must be strings or numbers.')
                                ->end()
                            ->end()
                            ->defaultValue([])
                        ->end()
                    ->end()
                    ->validate()
                        ->ifTrue(static fn (array $resolver): bool => [] !== $resolver['inputs'] && null === $resolver['path'])
                        ->thenInvalid('"resolver.inputs" requires "resolver.path": inputs select contexts of a Resolver document.')
                    ->end()
                ->end()
                ->arrayNode('color_scheme')
                    ->info('The Resolver modifier whose contexts the CSS output writes as the light and dark color schemes.')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('modifier')
                            ->defaultValue('scheme')
                            ->cannotBeEmpty()
                            ->info('Name of the modifier.')
                        ->end()
                        ->scalarNode('light')
                            ->defaultValue('light')
                            ->cannotBeEmpty()
                            ->info('Context written to :root.')
                        ->end()
                        ->scalarNode('dark')
                            ->defaultValue('dark')
                            ->cannotBeEmpty()
                            ->info('Context whose differences are written for prefers-color-scheme: dark and [data-theme="dark"].')
                        ->end()
                    ->end()
                ->end()
                ->scalarNode('css_prefix')
                    ->defaultValue('dt')
                    ->cannotBeEmpty()
                    ->validate()
                        ->ifTrue(static fn (mixed $value): bool => !\is_string($value) || !preg_match('/^[A-Za-z_][A-Za-z0-9_-]*$/', $value))
                        ->thenInvalid('The CSS prefix must start with a letter or underscore and contain only letters, digits, underscores, or hyphens.')
                    ->end()
                    ->info('Application-owned prefix for generated CSS custom properties.')
                ->end()
                ->scalarNode('dump_directory')
                    ->defaultValue(self::DUMP_DIRECTORY)
                    ->cannotBeEmpty()
                    ->info('Directory where the stylesheet is written, for AssetMapper, bundlers and editors to read.')
                ->end()
            ->end()
        ;
    }

    /**
     * @param array<string, mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $projectDir = $builder->getParameter('kernel.project_dir');
        \assert(\is_string($projectDir));

        $pathsConfig = $config['paths'] ?? [];
        \assert(\is_array($pathsConfig));
        /** @var list<string> $pathsConfig */
        $paths = array_map(
            fn (string $path): string => $this->resolveProjectPath($path, $projectDir, $builder),
            $pathsConfig,
        );
        $resolver = $config['resolver'];
        \assert(\is_array($resolver));
        $colorScheme = $config['color_scheme'];
        \assert(\is_array($colorScheme));
        $resolverPath = \is_string($resolver['path'] ?? null)
            ? $this->resolveProjectPath($resolver['path'], $projectDir, $builder)
            : null;
        $dumpDirectory = $config['dump_directory'];
        \assert(\is_string($dumpDirectory));

        $container->parameters()
            ->set('.ux_design_tokens.paths', $paths)
            ->set('.ux_design_tokens.resolver_path', $resolverPath)
            ->set('.ux_design_tokens.allowed_roots', $this->allowedRoots($paths, $resolverPath, $projectDir))
            ->set('.ux_design_tokens.resolver_inputs', $resolver['inputs'])
            ->set('.ux_design_tokens.color_scheme.modifier', $colorScheme['modifier'])
            ->set('.ux_design_tokens.color_scheme.light', $colorScheme['light'])
            ->set('.ux_design_tokens.color_scheme.dark', $colorScheme['dark'])
            ->set('.ux_design_tokens.css_prefix', $config['css_prefix'])
            ->set('.ux_design_tokens.dump_directory', $this->resolveProjectPath($dumpDirectory, $projectDir, $builder))
        ;

        // A path built from an environment variable is unknown until runtime.
        foreach ([...$paths, $resolverPath] as $path) {
            if (!\is_string($path) || $this->holdsEnvPlaceholder($path, $builder)) {
                continue;
            }
            if (is_file($path)) {
                $builder->addResource(new FileResource($path));
            } else {
                $builder->fileExists($path);
            }
        }

        $builder->registerAttributeForAutoconfiguration(AsDesignTokensDumper::class, static function (ChildDefinition $definition, AsDesignTokensDumper $dumper, \ReflectionClass $class): void {
            if ('' === $dumper->format) {
                throw new LogicException(\sprintf('The #[AsDesignTokensDumper] attribute of "%s" needs a format name.', $class->getName()));
            }
            if (!$class->implementsInterface(DumperInterface::class)) {
                throw new LogicException(\sprintf('"%s" has the #[AsDesignTokensDumper] attribute and must implement "%s".', $class->getName(), DumperInterface::class));
            }

            $definition->addTag('ux_design_tokens.dumper', ['format' => $dumper->format]);
        });

        $container->import('../config/services.php');

        // Invalidates a stylesheet written with another configuration.
        $builder->getDefinition('.ux_design_tokens.stylesheet_cache')->replaceArgument(7, hash('xxh128', serialize([
            $paths,
            $resolverPath,
            $resolver['inputs'],
            $colorScheme,
            $config['css_prefix'],
        ])));

        $bundles = $builder->hasParameter('kernel.bundles') ? $builder->getParameter('kernel.bundles') : [];

        if (\is_array($bundles) && isset($bundles['FrameworkBundle'])) {
            $container->import('../config/cache.php');
        }

        if (\is_array($bundles) && isset($bundles['TwigBundle'])) {
            $container->import('../config/twig.php');
        }

        if ($this->isAssetMapperAvailable($builder)) {
            $container->import('../config/asset_mapper.php');
        }

        if ($builder->hasParameter('kernel.debug') && $builder->getParameter('kernel.debug')) {
            $container->import('../config/debug.php');
        }
    }

    /**
     * @param list<string> $paths
     *
     * @return list<string>
     */
    private function allowedRoots(array $paths, ?string $resolverPath, string $projectDir): array
    {
        $roots = [];
        foreach ([$projectDir, ...array_map('dirname', $paths), null !== $resolverPath ? \dirname($resolverPath) : null] as $directory) {
            if (\is_string($directory) && false !== $real = realpath($directory)) {
                $roots[$real] = true;
            }
        }

        return array_keys($roots);
    }

    private function holdsEnvPlaceholder(string $value, ContainerBuilder $builder): bool
    {
        if (str_contains($value, '%env(')) {
            return true;
        }

        $envs = [];
        $builder->resolveEnvPlaceholders($value, null, $envs);

        return [] !== $envs;
    }

    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        if (!$this->isAssetMapperAvailable($builder)) {
            return;
        }

        $projectDir = $builder->getParameter('kernel.project_dir');
        \assert(\is_string($projectDir));

        // The configuration is not processed yet: the last value given wins, as it will then.
        $directory = self::DUMP_DIRECTORY;
        foreach ($builder->getExtensionConfig($this->extensionAlias) as $config) {
            $configured = \is_array($config) ? $config['dump_directory'] ?? null : null;
            if (\is_string($configured) && '' !== $configured) {
                $directory = $configured;
            }
        }
        $directory = $this->resolveProjectPath($directory, $projectDir, $builder);

        // AssetMapper refuses to start on a mapped directory that does not exist.
        if (!$this->holdsEnvPlaceholder($directory, $builder)) {
            try {
                new Filesystem()->mkdir($directory);
            } catch (IOExceptionInterface $e) {
                throw new RuntimeException(\sprintf('Could not create the design token stylesheet directory "%s".', $directory), previous: $e);
            }
        }

        $builder->prependExtensionConfig('framework', [
            'asset_mapper' => [
                'paths' => [
                    $directory => self::ASSET_NAMESPACE,
                ],
            ],
        ]);
    }

    private function isAssetMapperAvailable(ContainerBuilder $builder): bool
    {
        if (!interface_exists(AssetMapperInterface::class)) {
            return false;
        }

        // Before Symfony 8.2, FrameworkBundle provided the AssetMapper configuration.
        if (!$builder->hasParameter('kernel.bundles_metadata')) {
            return false;
        }
        $bundlesMetadata = $builder->getParameter('kernel.bundles_metadata');
        if (!\is_array($bundlesMetadata)) {
            return false;
        }
        if (isset($bundlesMetadata['AssetMapperBundle'])) {
            return true;
        }

        $framework = $bundlesMetadata['FrameworkBundle'] ?? null;
        $path = \is_array($framework) ? $framework['path'] ?? null : null;

        return \is_string($path) && is_file($path.'/Resources/config/asset_mapper.php');
    }

    private function resolveProjectPath(string $path, string $projectDir, ContainerBuilder $builder): string
    {
        if ($this->holdsEnvPlaceholder($path, $builder)) {
            return $path;
        }

        $resolved = $builder->getParameterBag()->resolveValue($path);
        if (!\is_string($resolved)) {
            throw new InvalidArgumentException(\sprintf('The design token path "%s" must resolve to a string.', $path));
        }

        return Path::isAbsolute($resolved) ? $resolved : Path::join($projectDir, $resolved);
    }
}
