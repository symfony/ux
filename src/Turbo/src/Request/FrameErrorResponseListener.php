<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Turbo\Request;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

/**
 * Makes Turbo render the error responses to Turbo Frame requests as a full page visit.
 *
 * An error page does not contain the frame that Turbo expects: Turbo then writes
 * "Content missing" into the frame and the user never sees the error page. This
 * listener adds the "turbo-visit-control" meta tag to the <head> of such a response,
 * which tells Turbo to break out of the frame and to render the response as a page.
 *
 * @author Oskar Stark <oskarstark@googlemail.com>
 *
 * @see https://turbo.hotwired.dev/handbook/frames
 */
final class FrameErrorResponseListener
{
    private const META = '<meta name="turbo-visit-control" content="reload">';

    public function __invoke(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $frameId = $event->getRequest()->headers->get('Turbo-Frame');
        if (null === $frameId || '' === $frameId) {
            return;
        }

        $response = $event->getResponse();

        // 422 is the status code of a form re-rendered with its validation errors inside the frame
        if ($response->getStatusCode() < 400 || Response::HTTP_UNPROCESSABLE_ENTITY === $response->getStatusCode()) {
            return;
        }

        $mediaType = strtolower(trim(explode(';', $response->headers->get('Content-Type') ?? '', 2)[0]));
        if (!\in_array($mediaType, ['text/html', 'application/xhtml+xml'], true)) {
            return;
        }

        // Streamed and binary file responses have no content
        $content = $response->getContent();
        if (false === $content || '' === $content) {
            return;
        }

        if (false !== stripos($content, 'turbo-visit-control')) {
            return;
        }

        // The error is meant to be rendered inside the frame
        $id = preg_quote($frameId, '/');
        if (preg_match('/<(?i:turbo-frame)\s[^>]*?(?<=\s)(?i:id)\s*=\s*(?:"'.$id.'"|\''.$id.'\'|'.$id.'(?=[\s>]))/', $content)) {
            return;
        }

        $content = preg_replace('/<head(?:\s[^>]*)?>/i', '$0'.self::META, $content, 1, $count);
        if (null === $content || 1 !== $count) {
            return;
        }

        $response->setContent($content);

        if ($response->headers->has('Content-Length')) {
            $response->headers->set('Content-Length', (string) \strlen($content));
        }
    }
}
