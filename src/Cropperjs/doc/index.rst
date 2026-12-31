Symfony UX Cropper.js
=====================

Symfony UX Cropper.js is a Symfony bundle integrating the
`Cropper.js`_ library in Symfony applications. It is part of
`the Symfony UX initiative`_.

Installation
------------

.. caution::

    Before you start, make sure you have `StimulusBundle configured in your app`_.

Install the bundle using Composer and Symfony Flex:

.. code-block:: terminal

    $ composer require symfony/ux-cropperjs

If you're using `Symfony Reprise`_ or Webpack Encore, install your assets and
restart your build (not needed if you're using AssetMapper):

.. code-block:: terminal

    $ npm install --force

    # with Symfony Reprise
    $ npm run dev

    # with Webpack Encore
    $ npm run watch

.. note::

    For more complex installation scenarios, you can install the JavaScript assets through the `@symfony/ux-cropperjs npm package`_

Configuring the Image Driver
----------------------------

The server-side cropping (``Crop::getCroppedImage()`` and
``Crop::getCroppedThumbnail()``) is powered by `Intervention Image`_. By
default it uses the ``gd`` driver. You can switch to ``imagick`` or ``vips``
through the bundle configuration:

.. code-block:: yaml

    # config/packages/cropperjs.yaml
    cropperjs:
        driver: gd # "gd" (default), "imagick" or "vips"

The ``gd`` and ``imagick`` drivers ship with ``intervention/image`` (make sure
the matching ``ext-gd`` or ``ext-imagick`` PHP extension is enabled). The
``vips`` driver additionally requires the ``intervention/image-driver-vips``
package, the libvips system library and the ``ext-ffi`` PHP extension:

.. code-block:: terminal

    $ composer require intervention/image-driver-vips

.. note::

    The bundle supports ``intervention/image`` versions 2, 3 and 4. The
    ``driver`` option requires version 3 or higher: on version 2, only
    ``gd`` and ``imagick`` are available, and ``vips`` is rejected.
    Upgrading to version 4 is recommended, as version 2 triggers PHP
    deprecations.

Using a custom driver
~~~~~~~~~~~~~~~~~~~~~

If you need full control over the Intervention Image driver, register your own
service implementing ``Intervention\Image\Interfaces\DriverInterface`` and
reference it with the ``driver_service`` option. When set, it takes precedence
over ``driver``:

.. code-block:: yaml

    # config/packages/cropperjs.yaml
    cropperjs:
        driver_service: App\Image\MyCustomDriver

.. note::

    The ``driver_service`` option requires ``intervention/image``
    version 3 or higher, as version 2 has no ``DriverInterface``.

Usage
-----

To use Symfony UX Cropper.js, inject the ``CropperInterface`` service,
create a Crop object, and use this object inside a standard form::

    // ...
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\UX\Cropperjs\Factory\CropperInterface;
    use Symfony\UX\Cropperjs\Form\CropperType;

    class HomeController extends AbstractController
    {
        #[Route('/', name: 'app_homepage')]
        public function index(CropperInterface $cropper, Request $request): Response
        {
            $crop = $cropper->createCrop('/server/path/to/the/image.jpg');
            $crop->setCroppedMaxSize(2000, 1500);

            $form = $this->createFormBuilder(['crop' => $crop])
                ->add('crop', CropperType::class, [
                    'public_url' => '/public/url/to/the/image.jpg',
                    'cropper_options' => [
                        'aspectRatio' => 2000 / 1500,
                    ],
                ])
                ->getForm()
            ;

            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                // Get the cropped image data (as a string)
                $crop->getCroppedImage();

                // Create a thumbnail of the cropped image (as a string)
                $crop->getCroppedThumbnail(200, 150);

                // ...
            }

            return $this->render('home/index.html.twig', [
                'form' => $form->createView(),
            ]);
        }
    }

These ``cropper_options`` can be any `the Cropper.js options`_.
Only ``checkOrientation`` has another default value, ``false``, because browsers already apply the orientation that phones store in their photos.
The ``gd`` driver needs the ``ext-exif`` PHP extension to do the same on the server.

Once created in PHP, a crop form is a normal form, meaning you can
display it using Twig as you would normally with any form:

.. code-block:: twig

    {{ form(form) }}

Extend the default behavior
~~~~~~~~~~~~~~~~~~~~~~~~~~~

Symfony UX Cropper.js allows you to extend its default behavior using a
custom Stimulus controller:

.. code-block:: javascript

    // mycropper_controller.js

    import { Controller } from '@hotwired/stimulus';

    export default class extends Controller {
        connect() {
            this.element.addEventListener('cropperjs:pre-connect', this._onPreConnect);
            this.element.addEventListener('cropperjs:connect', this._onConnect);
        }

        disconnect() {
            // You should always remove listeners when the controller is disconnected to avoid side effects
            this.element.removeEventListener('cropperjs:connect', this._onConnect);
            this.element.removeEventListener('cropperjs:pre-connect', this._onPreConnect);
        }

        _onPreConnect(event) {
            // The cropper has not yet been created and options can be modified
            console.log(event.detail.options);
            console.log(event.detail.img);
        }

        _onConnect(event) {
            // The cropper was just created and you can access details from the event
            console.log(event.detail.cropper);
            console.log(event.detail.options);
            console.log(event.detail.img);

            // For instance you can listen to additional events
            event.detail.img.addEventListener('cropend', function () {
                // ...
            });
        }
    }

Then in your form, add your controller as an HTML attribute::

    $form = $this->createFormBuilder(['crop' => $crop])
        ->add('crop', CropperType::class, [
            'public_url' => '/public/url/to/the/image.jpg',
            'cropper_options' => [
                'aspectRatio' => 2000 / 1800,
            ],
            'attr' => ['data-controller' => 'mycropper'],
        ])
        ->getForm()
    ;

Backward Compatibility promise
------------------------------

This bundle aims at following the same Backward Compatibility promise as
the Symfony framework:
https://symfony.com/doc/current/contributing/code/bc.html

.. _`Cropper.js`: https://fengyuanchen.github.io/cropperjs/
.. _`Intervention Image`: https://image.intervention.io/
.. _`the Symfony UX initiative`: https://ux.symfony.com/
.. _`the Cropper.js options`: https://github.com/fengyuanchen/cropperjs/blob/main/README.md#options
.. _StimulusBundle configured in your app: https://symfony.com/bundles/StimulusBundle/current/index.html
.. _`@symfony/ux-cropperjs npm package`: https://www.npmjs.com/package/@symfony/ux-cropperjs
.. _`Symfony Reprise`: https://github.com/symfony/reprise
