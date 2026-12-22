Symfony UX Core
===============

Symfony UX Core is a Symfony bundle that holds code shared by several packages of
`the Symfony UX initiative`_.

Installation
------------

The Symfony UX packages already require this bundle, so your application does
not need to install it. You only need to install it if you write your own
bundle:

.. code-block:: terminal

    $ composer require symfony/ux-core

On Symfony 8.1 and later, the Symfony UX bundles enable this bundle for you. On
earlier versions, `Symfony Flex`_ enables it. If your application does not use
Flex, add it to ``config/bundles.php``::

    // config/bundles.php
    return [
        // ...
        Symfony\UX\Core\UXCoreBundle::class => ['all' => true],
    ];

Registering the Assets of a Bundle
----------------------------------

A bundle can add its assets directory to the ``framework.asset_mapper.paths``
option. This breaks the container build if the application cannot use
AssetMapper. Call ``AssetMapperHelper::isAvailable()`` first to avoid this::

    // src/AcmeUxExampleBundle.php
    namespace Acme\UxExampleBundle;

    use Symfony\Component\DependencyInjection\ContainerBuilder;
    use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
    use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
    use Symfony\UX\Core\AssetMapper\AssetMapperHelper;

    class AcmeUxExampleBundle extends AbstractBundle
    {
        public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
        {
            if (!AssetMapperHelper::isAvailable($builder)) {
                return;
            }

            $builder->prependExtensionConfig('framework', [
                'asset_mapper' => [
                    'paths' => [
                        __DIR__.'/../assets/dist' => '@acme/ux-example',
                    ],
                ],
            ]);
        }
    }

This method works with Symfony 8.2, where AssetMapper has its own bundle. It
also works with earlier versions, where FrameworkBundle holds the
configuration.

``AssetMapperHelper`` is the only class meant for your code. Everything else in
this bundle is internal.

Backward Compatibility Promise
------------------------------

This bundle aims to follow the same Backward Compatibility promise as the
Symfony framework:
https://symfony.com/doc/current/contributing/code/bc.html

.. _`the Symfony UX initiative`: https://ux.symfony.com/
.. _`Symfony Flex`: https://symfony.com/doc/current/setup/flex.html
