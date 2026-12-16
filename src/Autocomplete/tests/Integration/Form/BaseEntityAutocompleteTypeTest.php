<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Tests\Integration\Form;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\Autocomplete\Tests\Fixtures\Entity\Category;
use Symfony\UX\Autocomplete\Tests\Fixtures\Factory\CategoryFactory;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\CategoryWithCallbackAsCustomValue;
use Symfony\UX\Autocomplete\Tests\Fixtures\Form\CategoryWithPropertyNameAsCustomValue;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class BaseEntityAutocompleteTypeTest extends KernelTestCase
{
    use Factories;
    use ResetDatabase;

    public function testSubmitLoadsOnlyTheEntityOfThePropertyPathChoiceValue(): void
    {
        $this->createCategories();
        $form = $this->createForm(CategoryWithPropertyNameAsCustomValue::class);

        $form->submit('code3');

        $this->assertTrue($form->isSynchronized());
        $this->assertSame('code3', $form->getData()->getCode());
        $this->assertSame(1, $this->countLoadedCategories());
    }

    public function testSubmitOfMultipleValuesLoadsOnlyTheirEntities(): void
    {
        $this->createCategories();
        $form = $this->createForm(CategoryWithPropertyNameAsCustomValue::class, ['multiple' => true]);

        $form->submit(['code5', 'code3']);

        $this->assertTrue($form->isSynchronized());
        $this->assertSame(['code5', 'code3'], array_map(static fn (Category $category) => $category->getCode(), [...$form->getData()]));
        $this->assertSame(2, $this->countLoadedCategories());
    }

    public function testSubmitOfAnUnknownValueLoadsNoEntity(): void
    {
        $this->createCategories();
        $form = $this->createForm(CategoryWithPropertyNameAsCustomValue::class);

        $form->submit('unknown');

        $this->assertFalse($form->isSynchronized());
        $this->assertSame(0, $this->countLoadedCategories());
    }

    public function testSubmitKeepsTheConditionsOfTheQueryBuilder(): void
    {
        $this->createCategories();
        $form = $this->createForm(CategoryWithPropertyNameAsCustomValue::class, [
            'query_builder' => static fn (EntityRepository $repository) => $repository->createQueryBuilder('c')
                ->andWhere('c.code <> :code')
                ->setParameter('code', 'code3'),
        ]);

        $form->submit('code3');

        $this->assertFalse($form->isSynchronized());
    }

    public function testSubmitWithALimitInTheQueryBuilder(): void
    {
        $this->createCategories();
        $form = $this->createForm(CategoryWithPropertyNameAsCustomValue::class, [
            'query_builder' => static fn (EntityRepository $repository) => $repository->createQueryBuilder('c')
                ->orderBy('c.id')
                ->setMaxResults(5),
        ]);

        $form->submit('code3');

        $this->assertTrue($form->isSynchronized());
        $this->assertSame('code3', $form->getData()->getCode());
    }

    public function testRenderingLoadsOnlyTheEntityOfTheData(): void
    {
        $this->createCategories();
        $category = self::getContainer()->get(EntityManagerInterface::class)->getRepository(Category::class)->findOneBy(['code' => 'code3']);
        $form = $this->createForm(CategoryWithPropertyNameAsCustomValue::class, [], $category);

        $view = $form->createView();

        $this->assertSame('code3', $view->vars['value']);
        $this->assertSame(1, $this->countLoadedCategories());
    }

    public function testSubmitWithACallableChoiceValue(): void
    {
        $this->createCategories();
        $form = $this->createForm(CategoryWithCallbackAsCustomValue::class);

        $form->submit('code3');

        $this->assertTrue($form->isSynchronized());
        $this->assertSame('code3', $form->getData()->getCode());
    }

    private function createCategories(): void
    {
        CategoryFactory::createMany(10, static fn (int $i) => ['name' => 'foo'.$i, 'code' => 'code'.$i]);
        self::getContainer()->get(EntityManagerInterface::class)->clear();
    }

    private function createForm(string $type, array $options = [], ?Category $data = null): FormInterface
    {
        return self::getContainer()->get('form.factory')->createNamed('category', $type, $data, $options + ['csrf_protection' => false]);
    }

    private function countLoadedCategories(): int
    {
        return \count(self::getContainer()->get(EntityManagerInterface::class)->getUnitOfWork()->getIdentityMap()[Category::class] ?? []);
    }
}
