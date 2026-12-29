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
use PHPUnit\Framework\Attributes\Group;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;

#[Group('skip-on-lowest')]
final class ShadcnFormThemeTest extends FormThemeTestCase
{
    /**
     * @return iterable<string, array{class-string, array<string, mixed>, string}>
     */
    public static function provideFieldsRenderedByAComponent(): iterable
    {
        yield 'text' => [TextType::class, [], 'input[type="text"][data-slot="input"]'];
        yield 'email' => [EmailType::class, [], 'input[type="email"][data-slot="input"]'];
        yield 'file' => [FileType::class, [], 'input[type="file"][data-slot="input"]'];
        yield 'date' => [DateType::class, ['widget' => 'single_text'], 'input[type="date"][data-slot="input"]'];
        yield 'textarea' => [TextareaType::class, [], 'textarea[data-slot="textarea"]'];
        yield 'select' => [ChoiceType::class, ['choices' => ['A' => 'a']], 'select[data-slot="native-select"]'];
        yield 'checkbox' => [CheckboxType::class, [], '[data-slot="checkbox"] > input[type="checkbox"]'];
        yield 'radio' => [RadioType::class, [], 'input[type="radio"][data-slot="radio-group-item"]'];
        yield 'button' => [ButtonType::class, [], 'button[type="button"][data-slot="button"]'];
        yield 'submit' => [SubmitType::class, [], 'button[type="submit"][data-slot="button"]'];
    }

    public function testLegendOfANestedFormIsLargerThanTheOneOfASingleField(): void
    {
        $form = $this->createForm([
            'address' => [FormType::class, []],
            'plan' => [ChoiceType::class, ['expanded' => true, 'choices' => ['Free' => 'free']]],
            'birthday' => [DateType::class, ['widget' => 'choice']],
        ]);

        $document = $this->render($form);

        $variants = [];
        foreach ($document->querySelectorAll('legend') as $legend) {
            $variants[trim($legend->textContent)] = $legend->getAttribute('data-variant');
        }
        $this->assertSame(['Address' => 'legend', 'Plan' => 'label', 'Birthday' => 'label'], $variants);
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function provideListBoxOptions(): iterable
    {
        yield 'multiple' => [['multiple' => true]];
        yield 'size' => [['attr' => ['size' => 4]]];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideListBoxOptions')]
    public function testSelectShowingSeveralOptionsIsNotADropdown(array $options): void
    {
        $form = $this->createForm(['tags' => [ChoiceType::class, ['choices' => ['A' => 'a', 'B' => 'b']] + $options]]);

        $document = $this->render($form);

        $select = $document->querySelector('select');
        $this->assertNull($select->closest('[data-slot="native-select-wrapper"]'));
        $this->assertStringContainsString('rounded-lg', $select->getAttribute('class'));
        $this->assertSame(\array_key_exists('attr', $options) ? '4' : null, $select->getAttribute('size'));
    }

    public function testButtonVariantIsSetFromTheForm(): void
    {
        $form = $this->createForm(['cancel' => [SubmitType::class, ['attr' => ['variant' => 'outline']]]]);

        $document = $this->render($form);

        $this->assertSame('outline', $document->querySelector('button')->getAttribute('data-variant'));
    }

    public function testStateOfTheFieldIsSetOnItsRow(): void
    {
        $form = $this->createForm(['email' => [TextType::class, []], 'locked' => [TextType::class, ['disabled' => true]]]);
        $form->submit(['email' => 'nope']);
        $form->get('email')->addError(new FormError('Not an email.'));

        $document = $this->render($form);

        $email = $document->getElementById('form_email')->closest('[data-slot="field"]');
        $this->assertSame('true', $email->getAttribute('data-invalid'));
        $locked = $document->getElementById('form_locked')->closest('[data-slot="field"]');
        $this->assertSame('true', $locked->getAttribute('data-disabled'));
    }

    protected static function kit(): string
    {
        return 'shadcn';
    }

    protected static function theme(): string
    {
        return 'shadcn/form-theme/templates/form/shadcn_layout.html.twig';
    }
}
