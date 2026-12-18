<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/test-autocomplete', name: 'app_test_autocomplete_')]
final class TestAutocompleteController extends AbstractController
{
    #[Route('/dynamic-form', name: 'dynamic_form')]
    public function dynamicForm(): Response
    {
        return $this->render('test/autocomplete_dynamic_form.html.twig');
    }

    #[Route('/turbo-morph', name: 'turbo_morph', methods: ['GET', 'POST'])]
    public function turboMorph(
        Request $request,
        #[MapQueryParameter] bool $remote = false,
        #[MapQueryParameter] string $alert = 'after',
        #[MapQueryParameter] bool $frame = false,
    ): Response {
        $invalid = $request->isMethod('POST');

        return $this->render('test/autocomplete_turbo_morph.html.twig', [
            'remote' => $remote,
            'frame' => $frame,
            'selected' => $invalid ? 'movie_2' : 'movie_1',
            'alert' => $invalid ? $alert : null,
        ], new Response('', $invalid ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK));
    }

    #[Route('/turbo-morph/frame', name: 'turbo_morph_frame')]
    public function turboMorphFrame(
        Request $request,
        #[MapQueryParameter] bool $remote = false,
        #[MapQueryParameter] string $alert = 'after',
    ): Response {
        // the test sets this cookie before it reloads the frame, since a morph reload requests the same URL
        $updated = $request->cookies->has('autocomplete_turbo_morph_updated');

        return $this->renderBlock('test/autocomplete_turbo_morph.html.twig', 'frame', [
            'remote' => $remote,
            'selected' => $updated ? 'movie_2' : 'movie_1',
            'alert' => $updated ? $alert : null,
        ]);
    }

    #[Route('/turbo-morph/stream', name: 'turbo_morph_stream')]
    public function turboMorphStream(
        #[MapQueryParameter] bool $remote = false,
        #[MapQueryParameter] string $alert = 'after',
    ): Response {
        return $this->renderBlock('test/autocomplete_turbo_morph.html.twig', 'stream', [
            'remote' => $remote,
            'selected' => 'movie_1',
            'alert' => $alert,
        ]);
    }

    #[Route('/movie', name: 'movie')]
    public function movie(Request $request): JsonResponse
    {
        $query = $request->query->get('query', '');

        $movies = [
            ['value' => 'movie_1', 'text' => 'The Matrix (1999)', 'title' => 'movie Movie #1'],
            ['value' => 'movie_2', 'text' => 'Inception (2010)', 'title' => 'movie Movie #2'],
            ['value' => 'movie_3', 'text' => 'The Dark Knight (2008)', 'title' => 'movie Movie #3'],
            ['value' => 'movie_4', 'text' => 'Interstellar (2014)', 'title' => 'movie Movie #4'],
            ['value' => 'movie_5', 'text' => 'Pulp Fiction (1994)', 'title' => 'movie Movie #5'],
        ];

        $results = array_filter($movies, static function ($movie) use ($query) {
            return '' === $query || false !== stripos($movie['text'], $query);
        });

        return $this->json([
            'results' => array_values($results),
        ]);
    }

    #[Route('/videogame', name: 'videogame')]
    public function videogame(Request $request): JsonResponse
    {
        $query = $request->query->get('query', '');

        $games = [
            ['value' => 'videogame_1', 'text' => 'Halo: Combat Evolved (2001)', 'title' => 'videogame Game #1'],
            ['value' => 'videogame_2', 'text' => 'The Legend of Zelda (1986)', 'title' => 'videogame Game #2'],
            ['value' => 'videogame_3', 'text' => 'Half-Life 2 (2004)', 'title' => 'videogame Game #3'],
            ['value' => 'videogame_4', 'text' => 'Portal (2007)', 'title' => 'videogame Game #4'],
            ['value' => 'videogame_5', 'text' => 'Mass Effect 2 (2010)', 'title' => 'videogame Game #5'],
        ];

        $results = array_filter($games, static function ($game) use ($query) {
            return '' === $query || false !== stripos($game['text'], $query);
        });

        return $this->json([
            'results' => array_values($results),
        ]);
    }
}
