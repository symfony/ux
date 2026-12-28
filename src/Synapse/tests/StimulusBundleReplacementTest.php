<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\UX\StimulusBundle\Dto\StimulusAttributes as LegacyStimulusAttributes;
use Symfony\UX\StimulusBundle\Helper\StimulusHelper as LegacyStimulusHelper;
use Symfony\UX\StimulusBundle\StimulusBundle;
use Symfony\UX\StimulusBundle\Twig\StimulusTwigExtension as LegacyStimulusTwigExtension;
use Symfony\UX\Synapse\Helper\StimulusHelper;
use Symfony\UX\Synapse\Tests\fixtures\Bundle\ThirdPartyBundle;
use Symfony\UX\Synapse\Tests\fixtures\LegacyStimulusHelperConsumer;
use Symfony\UX\Synapse\Tests\fixtures\ReplacementTestKernel;
use Symfony\UX\Synapse\Twig\StimulusTwigExtension;
use Symfony\UX\Synapse\UXSynapseBundle;

// TODO Remove this test for Symfony UX 4, with ReplacementTestKernel and LegacyStimulusHelperConsumer
final class StimulusBundleReplacementTest extends TestCase
{
    private ?ReplacementTestKernel $kernel = null;

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        $this->kernel?->removeDirectory();
        $this->kernel = null;
    }

    #[Group('skip-on-lowest')]
    #[RunInSeparateProcess]
    public function testNewHelperMatchesTheOldType(): void
    {
        $helper = new StimulusHelper(null);

        $accepted = (static fn (LegacyStimulusHelper $helper): LegacyStimulusHelper => $helper)($helper);

        self::assertSame($helper, $accepted);
    }

    #[Group('skip-on-lowest')]
    #[RunInSeparateProcess]
    public function testNewAttributesMatchTheOldType(): void
    {
        $helper = new StimulusHelper(null);

        $matches = $helper->createStimulusAttributes() instanceof LegacyStimulusAttributes;

        self::assertTrue($matches);
    }

    #[Group('skip-on-lowest')]
    #[RunInSeparateProcess]
    public function testNewTwigExtensionMatchesTheOldType(): void
    {
        $extension = new StimulusTwigExtension(new StimulusHelper(null));

        $matches = $extension instanceof LegacyStimulusTwigExtension;

        self::assertTrue($matches);
    }

    /**
     * @param class-string<BundleInterface> $bundle
     */
    #[DataProvider('provideBundles')]
    public function testOldServicesAreAvailable(string $bundle): void
    {
        $container = $this->boot([$bundle])->getContainer();
        $services = $container->get('test.service_container');

        $consumer = $container->get(LegacyStimulusHelperConsumer::class);

        self::assertSame($services->get('ux_synapse.helper'), $consumer->stimulusHelper);
        self::assertSame($services->get('ux_synapse.helper'), $services->get('stimulus.helper'));
        self::assertSame($services->get('ux_synapse.twig_extension'), $services->get('stimulus.twig_extension'));
    }

    /**
     * @return iterable<string, array{class-string<BundleInterface>}>
     */
    public static function provideBundles(): iterable
    {
        yield 'new name' => [UXSynapseBundle::class];
        yield 'old name' => [StimulusBundle::class];
    }

    public function testUsesTheStimulusConfiguration(): void
    {
        $kernel = $this->boot([UXSynapseBundle::class], [
            'stimulus' => ['controllers_json' => '/custom.json'],
        ]);

        $controllersJson = $kernel->getContainer()->getParameter('test.controllers_json');

        self::assertSame('/custom.json', $controllersJson);
    }

    public function testUsesTheStimulusConfigurationOfABundleRegisteredLater(): void
    {
        $kernel = $this->boot([UXSynapseBundle::class, ThirdPartyBundle::class], [
            'stimulus' => ['controller_paths' => ['/app']],
        ]);

        $controllerPaths = $kernel->getContainer()->getParameter('test.controller_paths');

        self::assertSame(['/third-party', '/app'], $controllerPaths);
    }

    public function testUxSynapseConfigurationWinsOverTheStimulusOne(): void
    {
        $kernel = $this->boot([UXSynapseBundle::class], [
            'ux_synapse' => ['controllers_json' => '/new.json'],
            'stimulus' => ['controllers_json' => '/old.json'],
        ]);

        $controllersJson = $kernel->getContainer()->getParameter('test.controllers_json');

        self::assertSame('/new.json', $controllersJson);
    }

    public function testTheStimulusConfigurationKeyDescribesItsOptions(): void
    {
        $container = new ContainerBuilder();
        new UXSynapseBundle()->build($container);

        $configuration = $container->getExtension('stimulus')->getConfiguration([], $container);

        self::assertInstanceOf(ConfigurationInterface::class, $configuration);
        self::assertSame([
            'controllers_json' => '/custom.json',
            'controller_paths' => ['%kernel.project_dir%/assets/controllers'],
        ], new Processor()->processConfiguration($configuration, [['controllers_json' => '/custom.json']]));
    }

    /**
     * @param list<class-string<BundleInterface>> $bundles
     * @param array<string, array<string, mixed>> $extensionConfigs
     */
    private function boot(array $bundles, array $extensionConfigs = []): ReplacementTestKernel
    {
        $this->kernel = new ReplacementTestKernel($bundles, $extensionConfigs);
        $this->kernel->boot();

        return $this->kernel;
    }
}
