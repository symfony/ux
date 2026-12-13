<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent;

use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Symfony\Contracts\Service\ResetInterface;
use Symfony\UX\TwigComponent\Event\PostRenderEvent;
use Symfony\UX\TwigComponent\Event\PreCreateForRenderEvent;
use Symfony\UX\TwigComponent\Event\PreRenderEvent;
use Twig\Environment;
use Twig\TemplateWrapper;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 *
 * @internal
 */
final class ComponentRenderer implements ComponentRendererInterface, ResetInterface
{
    private array $templateClasses = [];

    /** @var array<string, TemplateWrapper> */
    private array $parentTemplates = [];

    /** @var array<string, bool> */
    private array $silentPostRender = [];

    public function __construct(
        private Environment $twig,
        private EventDispatcherInterface $dispatcher,
        private ComponentFactory $factory,
        private ComponentProperties $componentProperties,
        private ComponentStack $componentStack,
    ) {
    }

    /**
     * Allow the render process to be short-circuited.
     */
    public function preCreateForRender(string $name, array $props = []): ?string
    {
        if (!$this->factory->hasListenersFor(PreCreateForRenderEvent::class, $name, $props)) {
            return null;
        }

        $event = new PreCreateForRenderEvent($name, $props);
        $this->dispatcher->dispatch($event);

        return $event->getRenderedString();
    }

    public function createAndRender(string $name, array $props = []): string
    {
        if ($preRendered = $this->preCreateForRender($name, $props)) {
            return $preRendered;
        }

        return $this->render($this->factory->create($name, $props));
    }

    public function render(MountedComponent $mounted): string
    {
        $event = $this->pushAndPreRender($mounted);

        $variables = $event->getVariables();
        // see ComponentNode. When rendering an individual embedded component,
        // *not* through its parent, we need to set the parent template.
        if ($templateIndex = $event->getTemplateIndex()) {
            $variables['__parent__'] = $event->getParentTemplateForEmbedded();
        }

        try {
            return $this->twig->loadTemplate(
                $this->templateClasses[$template = $event->getTemplate()] ??= $this->twig->getTemplateClass($template),
                $template,
                $templateIndex,
            )->render($variables);
        } finally {
            $mounted = $this->componentStack->pop();

            $this->postRender($mounted);
        }
    }

    public function startEmbeddedComponentRender(string $name, array $props, array $context, string $hostTemplateName, int $index): PreRenderEvent
    {
        return $this->prepareEmbeddedComponent($name, $props, $context, $hostTemplateName, $index, false);
    }

    /**
     * @return ($contextOnly is true ? array : PreRenderEvent)
     */
    public function prepareEmbeddedComponent(string $name, array $props, array $context, string $hostTemplateName, int $index, bool $contextOnly): PreRenderEvent|array
    {
        // Writing the key unconditionally would copy the caller's context, even when it already holds it
        if (true !== ($context[PreRenderEvent::EMBEDDED] ?? null)) {
            $context[PreRenderEvent::EMBEDDED] = true;
        }

        $mounted = $this->factory->create($name, $props);
        $mounted->addExtraMetadata('hostTemplate', $hostTemplateName);
        $mounted->addExtraMetadata('embeddedTemplateIndex', $index);

        return $this->pushAndPreRender($mounted, $context, true, $contextOnly);
    }

    public function finishEmbeddedComponentRender(): void
    {
        $mounted = $this->componentStack->pop();

        $this->postRender($mounted);
    }

    private function postRender(MountedComponent $mounted): void
    {
        $name = $mounted->getName();
        if ($this->silentPostRender[$name] ??= isset($this->factory->silentEventsFor($this->factory->metadataFor($name))[PostRenderEvent::class])) {
            return;
        }

        if ($this->factory->hasListenersFor(PostRenderEvent::class, $name, $mounted->getInputProps())) {
            $this->dispatcher->dispatch(new PostRenderEvent($mounted));
        }
    }

    private function pushAndPreRender(MountedComponent $mounted, array $context = [], bool $embedded = false, bool $contextOnly = false): PreRenderEvent|array
    {
        $this->componentStack->push($mounted);

        try {
            return $this->preRender($mounted, $context, $embedded, $contextOnly);
        } catch (\Throwable $e) {
            $this->componentStack->pop();

            throw $e;
        }
    }

    private function preRender(MountedComponent $mounted, array $context = [], bool $embedded = false, bool $contextOnly = false): PreRenderEvent|array
    {
        $component = $mounted->getComponent();
        $metadata = $this->factory->metadataFor($mounted->getName());

        $classProps = [];
        if (!$metadata->isAnonymous()) {
            $classProps = $this->componentProperties->getProperties($component, $metadata->isPublicPropsExposed());
        }

        // expose public properties and properties marked with ExposeInTemplate attribute
        $inputProps = $mounted->getInputProps();
        $variables = array_merge($context, $inputProps, $classProps);
        $variables[$metadata->getAttributesVar()] = $mounted->getAttributes();
        if (!isset($this->factory->silentEventsFor($metadata)[PreRenderEvent::class]) && $this->factory->hasListenersFor(PreRenderEvent::class, $metadata, $inputProps)) {
            $event = new PreRenderEvent($mounted, $metadata, $variables);
            $this->dispatcher->dispatch($event);
            $variables = $event->getVariables();
        }

        // add the component as "this"
        $variables['this'] = $component;
        $variables['computed'] = new ComputedPropertiesProxy($component);
        $variables['outerScope'] = $context;
        // keep this line for BC break reasons
        $variables['__props'] = $classProps;
        // add the context in a separate variable to keep track
        // of what is coming from outside the component, excluding props
        // as they override initial context values
        // Unlike array_diff_key(), this only copies the context when a prop overrides one of its variables
        foreach ([$inputProps, $classProps] as $props) {
            foreach ($props as $name => $value) {
                if (\array_key_exists($name, $context)) {
                    unset($context[$name]);
                }
            }
        }
        $variables['__context'] = $context;

        // Compiled templates only need the context. A dynamic template still needs the event to resolve its name.
        if (!$contextOnly || $metadata->getTemplateFromMethod()) {
            $event ??= new PreRenderEvent($mounted, $metadata, []);
        }

        if ($embedded) {
            // Used by the "extends" of the embedded template; a template wrapper spares Twig from resolving its name again
            $template = isset($event) ? $event->getTemplate() : $metadata->getTemplate();
            $variables['__parent__'] = $this->parentTemplates[$template] ??= $this->twig->load($template);
            $variables['outerBlocks'] ??= new BlockStack();
        }

        if (isset($event)) {
            $event->setVariables($variables);
        }

        return $contextOnly ? $variables : $event;
    }

    public function reset(): void
    {
        $this->templateClasses = [];
        $this->parentTemplates = [];
        $this->silentPostRender = [];
        $this->componentStack->reset();
    }
}
