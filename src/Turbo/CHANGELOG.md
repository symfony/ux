# CHANGELOG

## 3.9.1

- Escape `-` as `%2D` in the values of composite identifiers in default Mercure topics, so that two entities can't get the same topic (security fix).
  **BC note:** this changes the topic of an entity when a value of its composite identifier contains a `-`. Pages rendered before the upgrade need to be reloaded, and topics built by the app itself need the same change.

## 3.9.0

- Add support for MercureBundle ^0.7 and Mercure ^0.10
- Render the error responses (4xx and 5xx, except 422) to Turbo Frame requests as a full page visit instead of "Content missing" inside the frame, and add the `turbo.frame.break_out_on_error` option to disable it

## 3.7.0

- Render the HTML attributes of `<twig:Turbo:Stream:From>` on the `<turbo-mercure-stream-source>` element, and add an `attributes` argument to `turbo_stream_from()`
- Add a `subscribe` option to `turbo_stream_from()` and `<twig:Turbo:Stream:From>`, to grant a private stream source more topics than the ones it listens to
- Add the `turbo.mercure.ignore_cookie_domain_errors` option, to render nothing and log a warning instead of failing when the authorization cookie of a private stream source cannot be created for the domain of the page

## 3.6.0

- Support the Mercure protocol 1.0 in `turbo_stream_from()` and `<twig:Turbo:Stream:From>`: listening to every entity of a class subscribes to a URL Pattern (`:id`) instead of a URI Template (`{id}`), which the protocol 1.0 dropped
- `turbo_stream_listen()` throws an exception when the hub speaks the Mercure protocol 1.0: its Stimulus controller subscribes with the `topic` query parameter of the protocol 0.x; use `turbo_stream_from()` instead
- Add support for MercureBundle ^0.6 and Mercure ^0.9, which default hubs to the Mercure protocol 1.0

## 3.5.0

- Add support for Symfony 8.2's standalone `AssetMapperBundle`
- Fix broadcasting an entity whose identifier is made of associations
- Add support for Twig 4.
  On Twig 4, a Fully Qualified Class Name written with single backslashes in `turbo_stream_from()` or `<twig:Turbo:Stream:From>` resolves to the class it names, where Twig 3 dropped the backslashes and turned `'App\Entity\Book'` into the unusable topic `AppEntityBook`. Templates already using the documented `'App\\Entity\\Book'` form are unaffected.

## 3.2.0

- Prevent installation alongside `symfony/mercure` 0.7.0 and 0.7.1, which are incompatible

## 3.1.0

- Add a minimal layout for Turbo Frame responses, allowing `head` content like meta tags to work properly
- Add `TurboFrame` service methods and Twig functions `turbo_is_frame_request()`/`turbo_frame_request_id()` to detect Turbo Frame requests
- Add `<turbo-mercure-stream-source>` custom element, `turbo_stream_from()` Twig function and `<twig:Turbo:Stream:From>` Twig component
- Deprecate `turbo_stream_listen()` Twig function, use `turbo_stream_from()` or the `<twig:Turbo:Stream:From>` Twig component instead
- Deprecate `Symfony\UX\Turbo\Twig\TurboStreamListenRendererInterface` interface, use `Symfony\UX\Turbo\StreamSourceRendererInterface` instead
- Deprecate `Symfony\UX\Turbo\Bridge\Mercure\TurboStreamListenRenderer` class, use `Symfony\UX\Turbo\Bridge\Mercure\MercureStreamSourceRenderer` instead
- Deprecate `Symfony\UX\Turbo\Bridge\Mercure\TopicSet` class
- Deprecate the `mercure-turbo-stream` Stimulus controller, use the `<turbo-mercure-stream-source>` custom element instead

## 3.0.0

- Minimum required Symfony version is now 7.4
- Minimum required PHP version is now 8.4
- Remove old compatibility layer with deprecated `StimulusTwigExtension` from WebpackEncoreBundle ^1.0, use StimulusBundle instead
- Remove BC layer for `TurboStreamListenRendererInterface::renderTurboStreamListen()` `$eventSourceOptions` parameter

## 2.36.4

- Throw an `\InvalidArgumentException` when `TurboStream::action()` receives an attribute name that is not a valid HTML attribute name

## 2.35

- Allow Symfony UX 3.x packages

## 2.32

- Add support for MercureBundle ^0.4.1 and Mercure ^0.7.0

## 2.30

- Ensure compatibility with PHP 8.5

## 2.29.0

- Add Symfony 8 support

## 2.24.0

- Add Twig Extensions for `meta` tags
- Add support for authentication to the EventSource via `turbo_stream_listen`

## 2.22.0

- Add `<twig:Turbo:Stream>` component
- Add `<twig:Turbo:Frame>` component
- Add support for custom actions in `TurboStream` and `TurboStreamResponse`
- Add support for providing multiple mercure topics to `turbo_stream_listen`

## 2.21.0

- Add `Helper/TurboStream::append()` et al. methods
- Add `TurboStreamResponse`
- Add `<twig:Turbo:Stream:*>` components

## 2.19.0

- Fix Doctrine proxies are not Broadcasted #3139

## 2.15.0

- Add Turbo 8 support #1476
- Fix missing `use` statement used during broadcast #1475

## 2.14.2

- Fix using old `ClassUtils` class that's not used in newer versions of Doctrine

## 2.13.2

- Revert "Change JavaScript package to `type: module`"

## 2.13.0

- Add Symfony 7 support.
- Change JavaScript package to `type: module`

## 2.9.0

- Minimum PHP version is now 8.1

- Add support for symfony/asset-mapper

- Replace `symfony/webpack-encore-bundle` by `symfony/stimulus-bundle` in dependencies

## 2.7.0

- Add `assets/src` to `.gitattributes` to exclude source TypeScript files from
  installing.

- TypeScript types are now included.

## 2.6.1

- The `symfony/ux-turbo-mercure` package was abandoned and moved into this package.
  If you were previously using `symfony/ux-turbo-mercure`, you can remove it
  and only install mecure-bundle:

    ```
    composer require symfony/mercure-bundle
    composer remove symfony/ux-turbo-mercure
    ```

    After upgrading this package to 2.6.1, you should have a new entry in
    `assets/controllers.json` called `mercure-turbo-stream`. Change
    `enabled: false` to `enabled: true`.

## 2.6.0

- [BC BREAK] The `assets/` directory was moved from `Resources/assets/` to `assets/`. Make
  sure the path in your `package.json` file is updated accordingly.

- The directory structure of the bundle was updated to match modern best-practices.

## 2.3

- The `Broadcast` attribute can now be repeated, this is convenient to render several Turbo Streams Twig templates for the same change

## 2.2

- The topics defined in the `Broadcast` attribute now support expression language when prefixed with `@=`.

## 2.1

- `TurboStreamResponse` and `AddTurboStreamFormatSubscriber` have been removed, use native content negotiation instead:

    ```php
    use Symfony\UX\Turbo\TurboBundle;

    class TaskController extends AbstractController
    {
        public function new(Request $request): Response
        {
            // ...
            if (TurboBundle::STREAM_FORMAT === $request->getPreferredFormat()) {
                $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
                $response = $this->render('task/success.stream.html.twig', ['task' => $task]);
            } else {
                $response = $this->render('task/success.html.twig', ['task' => $task]);
            }

            return $response->setVary('Accept');
        }
    }
    ```

## 2.0

- Support for `stimulus` version 2 was removed and support for `@hotwired/stimulus`
  version 3 was added. See the [@symfony/stimulus-bridge CHANGELOG](https://github.com/symfony/stimulus-bridge/blob/main/CHANGELOG.md#300)
  for more details.
- Support added for Symfony 6
- `@hotwired/turbo` version bumped to stable 7.0.

## 1.3

- Package introduced! The new `symfony/ux-turbo` and `symfony/ux-turbo-mercure`
  were introduced.
