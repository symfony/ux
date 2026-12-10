<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\PropertyAccess\Exception\ExceptionInterface as PropertyAccessExceptionInterface;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadataFactory;
use Symfony\UX\LiveComponent\Util\LivePropWriter;
use Symfony\UX\LiveComponent\Util\RequestPropsExtractor;
use Symfony\UX\TwigComponent\Event\PostMountEvent;

/**
 * @author Nicolas Rigaud <squrious@protonmail.com>
 *
 * @internal
 */
class RequestInitializeSubscriber implements EventSubscriberInterface
{
    private readonly LivePropWriter $propWriter;

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly LiveComponentMetadataFactory $metadataFactory,
        private readonly RequestPropsExtractor $requestPropsExtractor,
        private readonly PropertyAccessorInterface $propertyAccessor,
    ) {
        $this->propWriter = new LivePropWriter($propertyAccessor);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PostMountEvent::class => ['onPostMount', 256],
        ];
    }

    public function onPostMount(PostMountEvent $event): void
    {
        if (!$event->getMetadata()->get('live', false)) {
            // Not a live component
            return;
        }

        $request = $this->requestStack->getMainRequest();

        if (null === $request) {
            return;
        }

        $metadata = $this->metadataFactory->getMetadata($event->getMetadata()->getName());

        if (!$metadata->hasQueryStringBindings($event->getComponent())) {
            return;
        }

        $requestData = $this->requestPropsExtractor->extract($request, $metadata, $event->getComponent());

        $component = $event->getComponent();

        foreach ($requestData as $name => $value) {
            try {
                $this->propWriter->write($component, $name, $value);
            } catch (PropertyAccessExceptionInterface $exception) {
                // Ignore errors
            }
        }
    }
}
