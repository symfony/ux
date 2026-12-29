<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Functional;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\Form\Forms;
use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Toolkit\Kit\KitContextRunner;
use Symfony\UX\Toolkit\Kit\KitFactory;
use Symfony\UX\Toolkit\Tests\TestHelperTrait;

abstract class FormThemeTestCase extends KernelTestCase
{
    use TestHelperTrait;

    abstract protected static function kit(): string;

    /**
     * The path of the theme, relative to the directory of the kits.
     */
    abstract protected static function theme(): string;

    /**
     * @return iterable<string, array{class-string, array<string, mixed>, string}>
     */
    abstract public static function provideFieldsRenderedByAComponent(): iterable;

    /**
     * @param class-string         $type
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideFieldsRenderedByAComponent')]
    public function testFieldIsRenderedByAComponent(string $type, array $options, string $selector): void
    {
        $form = $this->createForm(['field' => [$type, $options]]);

        $document = $this->render($form);

        $field = $document->querySelector($selector);
        $this->assertNotNull($field, $document->saveHtml());
        $this->assertSame('form_field', $field->id);
        $this->assertSame('form[field]', $field->getAttribute('name'));
    }

    public function testHelpAndErrorsAreAnnouncedWithTheField(): void
    {
        $form = $this->createForm(['email' => [TextType::class, ['help' => 'Your work address']]]);
        $form->submit(['email' => 'nope']);
        $form->get('email')->addError(new FormError('Not an email.'));
        $form->get('email')->addError(new FormError('Too short.'));

        $document = $this->render($form);

        $input = $document->querySelector('input');
        $this->assertSame('form_email_help form_email_error1 form_email_error2', $input->getAttribute('aria-describedby'));
        $this->assertSame('true', $input->getAttribute('aria-invalid'));
        $this->assertSame('Your work address', trim($document->getElementById('form_email_help')->textContent));
        $this->assertSame('Not an email.', trim($document->getElementById('form_email_error1')->textContent));
        $this->assertSame('Too short.', trim($document->getElementById('form_email_error2')->textContent));
    }

    public function testErrorsOfTheFormItselfAreRendered(): void
    {
        $form = $this->createForm(['name' => [TextType::class, []]]);
        $form->submit(['name' => 'Fabien']);
        $form->addError(new FormError('This account is locked.'));

        $document = $this->render($form);

        $this->assertSame('This account is locked.', trim($document->getElementById('form_error1')->textContent));
    }

    public function testCheckboxIsFollowedByItsLabel(): void
    {
        $form = $this->createForm(['terms' => [CheckboxType::class, ['label' => 'I agree', 'help' => 'Read them first', 'data' => true]]]);

        $document = $this->render($form);

        $checkbox = $document->getElementById('form_terms');
        $label = $document->querySelector('label[for="form_terms"]');
        $this->assertTrue($checkbox->hasAttribute('checked'));
        $this->assertSame('I agree', trim($label->textContent));
        $this->assertSame(\Dom\Node::DOCUMENT_POSITION_FOLLOWING, $checkbox->compareDocumentPosition($label));
        $this->assertSame('Read them first', trim($document->getElementById('form_terms_help')->textContent));
    }

    public function testExpandedChoicesAreGroupedUnderALegend(): void
    {
        $form = $this->createForm([
            'plan' => [ChoiceType::class, ['expanded' => true, 'choices' => ['Free' => 'free', 'Pro' => 'pro'], 'data' => 'pro']],
            'topics' => [ChoiceType::class, ['expanded' => true, 'multiple' => true, 'choices' => ['PHP' => 'php', 'JS' => 'js']]],
        ]);

        $document = $this->render($form);

        $plan = $document->querySelector('[role="radiogroup"]#form_plan');
        $this->assertSame('Plan', trim($plan->closest('fieldset')->querySelector('legend')->textContent));
        $this->assertCount(2, $plan->querySelectorAll('input[type="radio"][name="form[plan]"]'));
        $this->assertSame('pro', $plan->querySelector('input[checked]')->getAttribute('value'));
        $topics = $document->getElementById('form_topics');
        $this->assertSame('Topics', trim($topics->closest('fieldset')->querySelector('legend')->textContent));
        $this->assertCount(2, $topics->querySelectorAll('input[type="checkbox"][name="form[topics][]"]'));
    }

    public function testSelectKeepsTheAttributesOfItsPlaceholder(): void
    {
        $form = $this->createForm(['country' => [ChoiceType::class, ['placeholder' => 'Choose one', 'placeholder_attr' => ['disabled' => true], 'choices' => ['France' => 'fr']]]]);

        $document = $this->render($form);

        $placeholder = $document->querySelector('option[value=""]');
        $this->assertSame('Choose one', $placeholder->textContent);
        $this->assertTrue($placeholder->hasAttribute('disabled'));
        $this->assertTrue($placeholder->hasAttribute('selected'));
    }

    public function testSelectWithGroupsAndPreferredChoices(): void
    {
        $form = $this->createForm(['country' => [ChoiceType::class, ['choices' => ['Europe' => ['France' => 'fr', 'Italy' => 'it'], 'Japan' => 'jp'], 'preferred_choices' => ['jp'], 'data' => 'it']]]);

        $document = $this->render($form);

        $this->assertCount(2, $document->querySelectorAll('optgroup[label="Europe"] > option'));
        $this->assertCount(2, $document->querySelectorAll('option[value="jp"]'));
        $this->assertSame('it', $document->querySelector('option[selected]')->getAttribute('value'));
    }

    /**
     * @return iterable<string, array{class-string, array<string, mixed>, string}>
     */
    public static function provideFieldsWithoutRequiredSupport(): iterable
    {
        yield 'range' => [RangeType::class, [], 'input[type="range"]'];
        yield 'color' => [ColorType::class, [], 'input[type="color"]'];
        yield 'select without an empty option' => [ChoiceType::class, ['choices' => ['A' => 'a']], 'select'];
    }

    /**
     * @param class-string         $type
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideFieldsWithoutRequiredSupport')]
    public function testRequiredIsNotRenderedWhereHtmlForbidsIt(string $type, array $options, string $selector): void
    {
        $form = $this->createForm(['field' => [$type, $options + ['required' => true]]]);

        $document = $this->render($form);

        $this->assertFalse($document->querySelector($selector)->hasAttribute('required'));
    }

    /**
     * @return iterable<string, array{class-string, array<string, mixed>, string}>
     */
    public static function provideFieldsWithATitle(): iterable
    {
        yield 'input' => [TextType::class, [], 'input'];
        yield 'textarea' => [TextareaType::class, [], 'textarea'];
        yield 'select' => [ChoiceType::class, ['choices' => ['A' => 'a']], 'select'];
        yield 'checkbox' => [CheckboxType::class, [], 'input'];
        yield 'radio' => [RadioType::class, [], 'input'];
        yield 'submit' => [SubmitType::class, [], 'button'];
    }

    /**
     * @param class-string         $type
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideFieldsWithATitle')]
    public function testTitleIsTranslated(string $type, array $options, string $selector): void
    {
        $title = new class implements TranslatableInterface {
            public function trans(TranslatorInterface $translator, ?string $locale = null): string
            {
                return 'Bonjour';
            }
        };
        $form = $this->createForm(['field' => [$type, $options + ['attr' => ['title' => $title]]]]);

        $document = $this->render($form);

        $this->assertSame('Bonjour', $document->querySelector($selector)->getAttribute('title'));
    }

    public function testHiddenFieldHasNoVisibleWrapper(): void
    {
        $form = $this->createForm(['token' => [HiddenType::class, ['data' => 'secret']]]);

        $document = $this->render($form);

        $this->assertSame('secret', $document->querySelector('input[type="hidden"]')->getAttribute('value'));
        $this->assertNull($document->querySelector('label'));
    }

    public function testDisabledFieldIsDisabled(): void
    {
        $form = $this->createForm(['name' => [TextType::class, ['disabled' => true]]]);

        $document = $this->render($form);

        $this->assertTrue($document->querySelector('input')->hasAttribute('disabled'));
    }

    public function testCollectionPrototypeIsRendered(): void
    {
        $form = $this->createForm(['tags' => [CollectionType::class, ['entry_type' => TextType::class, 'allow_add' => true]]]);

        $document = $this->render($form);

        $prototype = $document->getElementById('form_tags')->getAttribute('data-prototype');
        $this->assertStringContainsString('name="form[tags][__name__]"', $prototype);
    }

    /**
     * @param array<string, array{class-string, array<string, mixed>}> $fields
     */
    protected function createForm(array $fields): FormInterface
    {
        $builder = Forms::createFormFactory()->createNamedBuilder('form', FormType::class);
        foreach ($fields as $name => [$type, $options]) {
            $builder->add($name, $type, $options);
        }

        return $builder->getForm();
    }

    protected function render(FormInterface $form): \Dom\HTMLDocument
    {
        $container = self::getContainer();
        $twig = $container->get('twig');
        $view = $form->createView();
        $twig->getRuntime(FormRenderer::class)->setTheme($view, [static::theme()]);

        /** @var KitFactory $kitFactory */
        $kitFactory = $container->get('ux_toolkit.kit.kit_factory');
        $kit = $kitFactory->createKitFromAbsolutePath(self::getLocalKitPath(static::kit()));

        /** @var KitContextRunner $kitContextRunner */
        $kitContextRunner = $container->get('ux_toolkit.kit.kit_context_runner');
        $template = $twig->createTemplate('{{ form(form) }}');
        $html = $kitContextRunner->runForKit($kit, static fn () => $template->render(['form' => $view]));

        return \Dom\HTMLDocument::createFromString($html, \LIBXML_NOERROR);
    }
}
