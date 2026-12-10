<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Form;

use Symfony\Component\Form\ChoiceList\View\ChoiceGroupView;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Contracts\Service\ResetInterface;
use Symfony\UX\Autocomplete\AutocompleteResults;
use Symfony\UX\Autocomplete\ExcludedValuesAwareAutocompleterInterface;
use Symfony\UX\Autocomplete\OptionsAwareAutocompleterInterface;

/**
 * A choice auto-completer that wraps a form type to get its information.
 *
 * @internal
 */
final class WrappedChoiceTypeAutocompleter implements OptionsAwareAutocompleterInterface, ExcludedValuesAwareAutocompleterInterface, ResetInterface
{
    use WrappedAutocompleterTrait;

    private ?FormInterface $form = null;
    private array $options = [];
    private array $excludedValues = [];

    public function __construct(
        private string $formType,
        private FormFactoryInterface $formFactory,
    ) {
    }

    public function fetchResults(string $query, int $page): AutocompleteResults
    {
        $form = $this->getForm();
        $view = $form->createView();

        $choices = $this->getChoicesFromForm($form, $view);
        $choices = $this->orderPreferredChoicesFirst($form, $view, $choices);

        if ($this->excludedValues) {
            $choices = array_values(array_filter($choices, fn (array $choice) => !\in_array($choice['value'], $this->excludedValues, true)));
        }

        // Filter choices by query (case-insensitive string matching on labels)
        if ('' !== $query) {
            $queryLower = mb_strtolower($query);
            $choices = array_filter($choices, static function (array $choice) use ($queryLower) {
                return str_contains(mb_strtolower($choice['text']), $queryLower);
            });
            $choices = array_values($choices);
        }

        $maxResults = $this->getMaxResults() ?? 10;
        $page = max(1, $page);
        $offset = ($page - 1) * $maxResults;
        if (!\is_int($offset)) {
            throw new BadRequestHttpException('The page is out of range.');
        }

        $pagedChoices = \array_slice($choices, $offset, $maxResults);
        $hasNextPage = \count($choices) > ($offset + $maxResults);

        return new AutocompleteResults($pagedChoices, $hasNextPage);
    }

    /**
     * @return list<array{text: string, value: mixed}>
     */
    private function getChoicesFromForm(FormInterface $form, FormView $view): array
    {
        $choiceList = $form->getConfig()->getAttribute('choice_list');
        if (null === $choiceList) {
            return [];
        }

        // the views hold the labels computed with the "choice_label" option
        $labels = [];
        foreach ([$view->vars['choices'] ?? [], $view->vars['preferred_choices'] ?? []] as $choiceViews) {
            foreach ($choiceViews as $choiceView) {
                foreach ($choiceView instanceof ChoiceGroupView ? $choiceView->choices : [$choiceView] as $choice) {
                    $labels[$choice->value] ??= $choice->label;
                }
            }
        }

        $originalKeys = $choiceList->getOriginalKeys();
        $choices = [];
        foreach ($choiceList->getValues() as $value) {
            $label = $labels[$value] ?? $originalKeys[$value] ?? $value;
            $choices[] = [
                'value' => $value,
                'text' => false === $label ? '' : (string) $label,
            ];
        }

        return $choices;
    }

    private function getMaxResults(): ?int
    {
        return $this->getForm()->getConfig()->getOption('max_results');
    }

    /**
     * @param list<array{text: string, value: mixed}> $choices
     *
     * @return list<array{text: string, value: mixed}>
     */
    private function orderPreferredChoicesFirst(FormInterface $form, FormView $view, array $choices): array
    {
        if (!$form->getConfig()->getOption('preferred_choices')) {
            return $choices;
        }

        $choicesByValue = array_column($choices, null, 'value');
        $preferredChoices = [];

        foreach ($view->vars['preferred_choices'] ?? [] as $preferredView) {
            foreach ($preferredView instanceof ChoiceGroupView ? $preferredView->choices : [$preferredView] as $choiceView) {
                if (isset($choicesByValue[$choiceView->value])) {
                    $preferredChoices[] = $choicesByValue[$choiceView->value];
                    unset($choicesByValue[$choiceView->value]);
                }
            }
        }

        return [...$preferredChoices, ...array_values($choicesByValue)];
    }
}
