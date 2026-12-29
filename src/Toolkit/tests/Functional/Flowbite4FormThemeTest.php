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

use PHPUnit\Framework\Attributes\Group;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;

#[Group('skip-on-lowest')]
final class Flowbite4FormThemeTest extends FormThemeTestCase
{
    /**
     * @return iterable<string, array{class-string, array<string, mixed>, string}>
     */
    public static function provideFieldsRenderedByAComponent(): iterable
    {
        yield 'text' => [TextType::class, [], 'input[type="text"].bg-neutral-secondary-medium'];
        yield 'email' => [EmailType::class, [], 'input[type="email"].bg-neutral-secondary-medium'];
        yield 'file' => [FileType::class, [], 'input[type="file"].cursor-pointer'];
        yield 'date' => [DateType::class, ['widget' => 'single_text'], 'input[type="date"].bg-neutral-secondary-medium'];
        yield 'textarea' => [TextareaType::class, [], 'textarea.bg-neutral-secondary-medium'];
        yield 'select' => [ChoiceType::class, ['choices' => ['A' => 'a']], 'select.bg-neutral-secondary-medium'];
        yield 'range' => [RangeType::class, [], 'input[type="range"].bg-neutral-quaternary'];
        yield 'checkbox' => [CheckboxType::class, [], 'input[type="checkbox"].accent-brand'];
        yield 'radio' => [RadioType::class, [], 'input[type="radio"].rounded-full'];
        yield 'button' => [ButtonType::class, [], 'button[type="button"].bg-neutral-secondary-medium'];
        yield 'submit' => [SubmitType::class, [], 'button[type="submit"].bg-brand'];
    }

    public function testMultipleSelectIsRenderedByAComponent(): void
    {
        $form = $this->createForm(['tags' => [ChoiceType::class, ['choices' => ['A' => 'a', 'B' => 'b'], 'multiple' => true, 'data' => ['b']]]]);

        $document = $this->render($form);

        $select = $document->querySelector('select[multiple].bg-neutral-secondary-medium');
        $this->assertSame('form[tags][]', $select->getAttribute('name'));
        $this->assertSame('b', $select->querySelector('option[selected]')->getAttribute('value'));
    }

    public function testLabelOfAnInvalidFieldIsRed(): void
    {
        $form = $this->createForm(['email' => [TextType::class, []], 'name' => [TextType::class, []]]);
        $form->submit(['email' => 'nope', 'name' => 'Fabien']);
        $form->get('email')->addError(new FormError('Not an email.'));

        $document = $this->render($form);

        $this->assertNotNull($document->querySelector('label[for="form_email"].text-fg-danger-strong'));
        $this->assertNotNull($document->querySelector('label[for="form_name"].text-heading'));
    }

    public function testButtonVariantIsSetFromTheForm(): void
    {
        $form = $this->createForm(['delete' => [SubmitType::class, ['attr' => ['variant' => 'danger']]]]);

        $document = $this->render($form);

        $button = $document->querySelector('button');
        $this->assertStringContainsString('bg-danger', $button->getAttribute('class'));
        $this->assertFalse($button->hasAttribute('variant'));
    }

    protected static function kit(): string
    {
        return 'flowbite-4';
    }

    protected static function theme(): string
    {
        return 'flowbite-4/form-theme/templates/form/flowbite_4_layout.html.twig';
    }
}
