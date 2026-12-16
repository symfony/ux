<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Functional\Form;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\UX\LiveComponent\Tests\Fixtures\Component\FormWithCollectionTypeComponent;
use Symfony\UX\LiveComponent\Tests\Fixtures\Entity\User;
use Symfony\UX\LiveComponent\Tests\Fixtures\Factory\CategoryFixtureEntityFactory;
use Symfony\UX\LiveComponent\Tests\Fixtures\Form\BlogPostFormType;
use Symfony\UX\LiveComponent\Tests\LiveComponentTestHelper;
use Zenstruck\Browser\Test\HasBrowser;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

use function Zenstruck\Foundry\Persistence\persist;
use function Zenstruck\Foundry\Persistence\refresh;

/**
 * @author Jakub Caban <kuba.iluvatar@gmail.com>
 */
class ComponentWithFormTest extends KernelTestCase
{
    use Factories;
    use HasBrowser;
    use LiveComponentTestHelper;
    use ResetDatabase;

    public function testFormValuesRebuildAfterFormChanges(): void
    {
        $browser = $this->browser();
        $crawler = $browser
            ->get('/render-template/render_form_with_collection_type')
            ->crawler()
        ;
        $div = $crawler->filter('[data-controller="live"]');
        $dehydratedProps = json_decode($div->attr('data-live-props-value'), true);

        // mimic user typing
        $updatedProps = [
            'blog_post_form.content' => 'changed description by user',
            'validatedFields' => ['blog_post_form.content'],
        ];

        $crawler = $browser
            // post to action, which will add a new embedded comment
            ->post('/_components/form_with_collection_type/addComment', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps, 'updated' => $updatedProps])],
            ])
            ->assertStatus(422)
            // look for original embedded form
            ->assertContains('<textarea id="blog_post_form_comments_0_content"')
            // look for new embedded form
            ->assertContains('<textarea id="blog_post_form_comments_1_content"')
            // changed text is still present
            ->assertContains('changed description by user</textarea>')
            // check that validation happened and stuck
            ->assertContains('The content field is too short')
            // make sure the title field did not suddenly become validated
            ->assertNotContains('The title field should not be blank')
            ->crawler()
        ;
        $div = $crawler->filter('[data-controller="live"]');
        $dehydratedProps = json_decode($div->attr('data-live-props-value'), true);
        // make sure the 2nd collection type was initialized, that it didn't
        // just "keep" the empty array that we set it to in the component
        $this->assertEquals(
            [
                ['content' => ''],
                ['content' => ''],
            ],
            $dehydratedProps['blog_post_form']['comments']
        );

        // fake that this field was being validated
        $updatedProps = ['validatedFields' => $dehydratedProps['validatedFields']];
        $updatedProps['validatedFields'][] = 'blog_post_form.comments.0.content';

        $crawler = $browser
            // post to action, which will remove the original embedded comment
            ->post('/_components/form_with_collection_type/removeComment', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps, 'updated' => $updatedProps, 'args' => ['index' => '0']])],
            ])
            ->assertStatus(422)
            // the original embedded form should be gone
            ->assertNotContains('<textarea id="blog_post_form_comments_0_content"')
            // the added one should still be present
            ->assertContains('<textarea id="blog_post_form_comments_1_content"')
            ->crawler()
        ;

        $div = $crawler->filter('[data-controller="live"]');
        $dehydratedProps = json_decode($div->attr('data-live-props-value'), true);
        // the embedded validated field should be gone, since its data is gone
        $this->assertEquals(
            ['blog_post_form.content'],
            $dehydratedProps['validatedFields']
        );

        $browser
            // empty the collection
            ->post('/_components/form_with_collection_type/removeComment', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps, 'args' => ['index' => '1']])],
            ])
            ->assertStatus(422)
            ->assertNotContains('<textarea id="blog_post_form_comments_')
        ;
    }

    public function testFormRemembersValidationFromInitialForm(): void
    {
        /** @var FormFactoryInterface $formFactory */
        $formFactory = self::getContainer()->get('form.factory');

        $form = $formFactory->create(BlogPostFormType::class);
        $form->submit(['title' => '', 'content' => '']);

        $mounted = $this->mountComponent('form_with_collection_type', [
            'form' => $form->createView(),
        ]);

        /** @var FormWithCollectionTypeComponent $component */
        $component = $mounted->getComponent();

        // component should recognize that it is already submitted
        $this->assertTrue($component->isValidated);

        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();
        $updatedProps = [
            'blog_post_form.content' => 'changed description',
            'validatedFields' => array_merge(
                $dehydratedProps['validatedFields'],
                ['blog_post_form.content']
            ),
        ];

        $this->browser()
            ->post('/_components/form_with_collection_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydratedProps,
                        'updated' => $updatedProps,
                    ]),
                ],
            ])
            // normal validation happened
            ->assertContains('The content field is too short')
            // title is STILL validated as all fields should be validated
            ->assertContains('The title field should not be blank')
        ;
    }

    public function testHandleCheckboxChanges(): void
    {
        $category = CategoryFixtureEntityFactory::createMany(5);
        $id = $category[0]->getId();

        $mounted = $this->mountComponent(
            'form_with_many_different_fields_type',
            [
                'initialData' => [
                    'choice_multiple' => [2],
                    'select_multiple' => [2],
                    'checkbox_checked' => true,
                ],
            ]
        );

        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();
        $this->assertSame([
            'text' => '',
            'textarea' => '',
            'range' => '',
            'choice' => '',
            'choice_required_with_placeholder' => '',
            'choice_required_with_empty_placeholder' => '',
            'choice_required_without_placeholder' => '2',
            'choice_required_without_placeholder_and_choice_group' => 'ok',
            'choice_required_with_preferred_choices_array' => 'foo_value',
            'choice_required_with_preferred_choices_callback' => '1',
            'choice_required_with_empty_preferred_choices' => 'ok',
            'choice_expanded' => '',
            'choice_multiple' => ['2'],
            'choice_multiple_disabled' => [],
            'choice_expanded_disabled' => '',
            'select_multiple' => ['2'],
            'entity' => (string) $id,
            'checkbox' => null,
            'checkbox_checked' => '1',
            'checkbox_checked_disabled' => null,
            'file' => '',
            'hidden' => '',
            'complexType' => [
                'sub_field' => '',
            ],
        ], $dehydratedProps['form']);

        $getUrl = static function (array $props, ?array $updatedProps = null) {
            $url = '/_components/form_with_many_different_fields_type?props='.urlencode(json_encode($props));
            if (null !== $updatedProps) {
                $url .= '&updated='.urlencode(json_encode($updatedProps));
            }

            return $url;
        };

        $browser = $this->browser()
            ->throwExceptions()
            ->post('/_components/form_with_many_different_fields_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydratedProps,
                    ]),
                ],
            ])
            ->assertSuccessful()
            ->assertContains('<input type="checkbox" id="form_choice_multiple_1" name="form[choice_multiple][]" value="2" checked="checked"')
            ->assertContains('<input type="checkbox" id="form_choice_multiple_0" name="form[choice_multiple][]" value="1"')
            ->assertContains('<input type="checkbox" id="form_checkbox" name="form[checkbox]" required="required" value="1"')
            ->assertContains('<input type="checkbox" id="form_checkbox_checked" name="form[checkbox_checked]" required="required" value="1" checked="checked"')
        ;

        // check both multiple fields
        $updatedProps = ['form' => ['choice_multiple' => ['1', '2']]];

        $crawler = $browser
            ->post('/_components/form_with_many_different_fields_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydratedProps,
                        'updated' => $updatedProps,
                    ]),
                ],
            ])
            ->assertContains('<input type="checkbox" id="form_choice_multiple_1" name="form[choice_multiple][]" value="2" checked="checked"')
            ->assertContains('<input type="checkbox" id="form_choice_multiple_0" name="form[choice_multiple][]" value="1" checked="checked"')
            ->crawler()
        ;
        $dehydratedProps = json_decode(
            $crawler->filter('div')->first()->attr('data-live-props-value'),
            true
        );
        $updatedProps = ['form' => [
            // uncheck multiple, check single checkbox
            'checkbox' => '1',
            'choice_multiple' => [],
            // uncheck previously checked checkbox
            'checkbox_checked' => null,
        ]];

        $crawler = $browser
            ->post('/_components/form_with_many_different_fields_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydratedProps,
                        'updated' => $updatedProps,
                    ]),
                ],
            ])
            ->assertContains('<input type="checkbox" id="form_choice_multiple_1" name="form[choice_multiple][]" value="2"')
            ->assertContains('<input type="checkbox" id="form_choice_multiple_0" name="form[choice_multiple][]" value="1"')
            ->assertContains('<input type="checkbox" id="form_checkbox" name="form[checkbox]" required="required" value="1" checked="checked"')
            ->assertContains('<input type="checkbox" id="form_checkbox_checked" name="form[checkbox_checked]" required="required" value="1"')
            ->crawler()
        ;
        $dehydratedProps = json_decode(
            $crawler->filter('div')->first()->attr('data-live-props-value'),
            true
        );
        $updatedProps = ['form' => [
            // check both multiple fields
            'select_multiple' => ['2', '1'],
        ]];

        $browser
            ->post('/_components/form_with_many_different_fields_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydratedProps,
                        'updated' => $updatedProps,
                    ]),
                ],
            ])
            ->assertContains('<option value="2" selected="selected">')
            ->assertContains('<option value="1" selected="selected">')
        ;
    }

    public function testLiveCollectionTypeAddButtonsByDefault(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('form_with_live_collection_type'))->getProps();

        $this->browser()
            ->post('/_components/form_with_live_collection_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated,
                    ]),
                ],
            ])
            ->assertContains('<button type="button" id="blog_post_form_comments_add"')
            ->assertContains('<button type="button" id="blog_post_form_comments_0_delete"')
        ;
    }

    public function testResetForm(): void
    {
        CategoryFixtureEntityFactory::createMany(5);
        $mounted = $this->mountComponent('form_with_many_different_fields_type');

        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();

        $browser = $this->browser();
        $crawler = $browser
            ->post('/_components/form_with_many_different_fields_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydratedProps,
                        'updated' => [
                            'form' => [
                                'text' => 'foo',
                                'textarea' => 'longer than 5',
                            ],
                            'validatedFields' => ['form.text', 'form.textarea'],
                        ],
                    ]),
                ],
            ])
            ->assertStatus(422)
            ->assertContains('textarea is too long')
            ->crawler()
        ;

        $div = $crawler->filter('[data-controller="live"]');
        $dehydratedProps = json_decode($div->attr('data-live-props-value'), true);

        $browser
            ->post('/_components/form_with_many_different_fields_type/submitAndResetForm', [
                'body' => ['data' => json_encode([
                    'props' => $dehydratedProps,
                    'updated' => ['form.textarea' => 'short'],
                ])],
            ])
            ->assertStatus(200)
            ->assertContains('<textarea id="form_textarea" name="form[textarea]" required="required"></textarea>')
        ;

        // try resetting without submitting
        $browser
            ->post('/_components/form_with_many_different_fields_type/resetFormWithoutSubmitting', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps])],
            ])
            ->assertStatus(200)
            ->assertNotContains('textarea is too long')
            ->assertContains('<textarea id="form_textarea" name="form[textarea]" required="required"></textarea>')
        ;
    }

    public function testLiveCollectionTypeFieldsAddedAndRemoved(): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('form_with_live_collection_type'))->getProps();
        $updatedProps = [];

        $this->browser()
            ->post('/_components/form_with_live_collection_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydratedProps,
                    ]),
                ],
            ])
            ->use(static function (Crawler $crawler) use (&$updatedProps) {
                // mimic user typing
                $updatedProps = [
                    'blog_post_form.content' => 'changed description by user',
                    'validatedFields' => ['blog_post_form.content'],
                ];
            })
            // post to action, which will add a new embedded comment
            ->post('/_components/form_with_live_collection_type/addCollectionItem', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps, 'updated' => $updatedProps, 'args' => ['name' => 'blog_post_form[comments]']])],
            ])
            ->assertStatus(422)
            // look for original embedded form
            ->assertContains('<textarea id="blog_post_form_comments_0_content"')
            // look for new embedded form
            ->assertContains('<textarea id="blog_post_form_comments_1_content"')
            // changed text is still present
            ->assertContains('changed description by user</textarea>')
            // check that validation happened and stuck
            ->assertContains('The content field is too short')
            // make sure the title field did not suddenly become validated
            ->assertNotContains('The title field should not be blank')
            ->use(function (Crawler $crawler) use (&$dehydratedProps) {
                $div = $crawler->filter('[data-controller="live"]');
                $dehydratedProps = json_decode($div->attr('data-live-props-value'), true);
                // make sure the 2nd collection type was initialized, that it didn't
                // just "keep" the empty array that we set it to in the component
                $this->assertEquals(
                    [
                        ['content' => ''],
                        ['content' => ''],
                    ],
                    $dehydratedProps['blog_post_form']['comments']
                );

                // fake that this field was being validated
                $updatedProps = ['validatedFields' => array_merge(
                    $dehydratedProps['validatedFields'],
                    ['blog_post_form.0.comments.content']
                )];
            })

            // post to action, which will remove the original embedded comment
            ->post('/_components/form_with_live_collection_type/removeCollectionItem', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps, 'updated' => $updatedProps, 'args' => ['name' => 'blog_post_form[comments]', 'index' => '0']])],
            ])
            ->assertStatus(422)
            // the original embedded form should be gone
            ->assertNotContains('<textarea id="blog_post_form_comments_0_content"')
            // the added one should still be present
            ->assertContains('<textarea id="blog_post_form_comments_1_content"')
            ->use(function (Crawler $crawler) {
                $div = $crawler->filter('[data-controller="live"]');
                $dehydratedProps = json_decode($div->attr('data-live-props-value'), true);
                // the embedded validated field should be gone, since its data is gone
                $this->assertEquals(
                    ['blog_post_form.content'],
                    $dehydratedProps['validatedFields']
                );
            })
        ;
    }

    public function testLiveCollectionTypeDoesNotReuseTheIndexOfARemovedItem(): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('form_with_live_collection_type'))->getProps();
        $removeArgs = ['name' => 'blog_post_form[comments]', 'index' => '0'];
        $addArgs = ['name' => 'blog_post_form[comments]'];

        $this->browser()
            ->post('/_components/form_with_live_collection_type/removeCollectionItem', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps, 'args' => $removeArgs])],
            ])
            ->assertStatus(200)
            ->assertNotContains('<textarea id="blog_post_form_comments_0_content"')
            ->use(static function (Crawler $crawler) use (&$dehydratedProps) {
                $div = $crawler->filter('[data-controller="live"]');
                $dehydratedProps = json_decode($div->attr('data-live-props-value'), true);
            })
            ->post('/_components/form_with_live_collection_type/addCollectionItem', [
                'body' => ['data' => json_encode(['props' => $dehydratedProps, 'args' => $addArgs])],
            ])
            ->assertStatus(200)
            ->assertNotContains('<textarea id="blog_post_form_comments_0_content"')
            ->assertContains('<textarea id="blog_post_form_comments_1_content"')
        ;
    }

    public function testFormValuesAreLimitedByMaxInputVars(): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('form_with_live_collection_type'))->getProps();
        $maxInputVars = (int) \ini_get('max_input_vars');

        // "title" and "content" are the two other values of the form
        foreach ([$maxInputVars - 2 => 200, $maxInputVars - 1 => 400] as $comments => $status) {
            $this->browser()
                ->post('/_components/form_with_live_collection_type', [
                    'body' => ['data' => json_encode([
                        'props' => $dehydratedProps,
                        'updated' => ['blog_post_form' => [
                            'title' => 'Title',
                            'content' => 'Content',
                            'comments' => array_fill(0, $comments, ['content' => 'Comment']),
                        ]],
                    ])],
                ])
                ->assertStatus($status)
            ;
        }
    }

    public function testEmptyCollectionEntriesCountAsFormValues(): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('form_with_live_collection_type'))->getProps();

        $this->browser()
            ->post('/_components/form_with_live_collection_type', [
                'body' => ['data' => json_encode([
                    'props' => $dehydratedProps,
                    'updated' => ['blog_post_form.comments' => array_fill(0, (int) \ini_get('max_input_vars'), [])],
                ])],
            ])
            ->assertStatus(400)
        ;
    }

    public function testTooManyValidatedFieldsAreRejected(): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('form_with_collection_type'))->getProps();
        $validatedFields = array_map(static fn (int $i): string => 'blog_post_form.field'.$i, range(1, 1001));

        $this->browser()
            ->post('/_components/form_with_collection_type', [
                'body' => ['data' => json_encode([
                    'props' => $dehydratedProps,
                    'updated' => ['validatedFields' => $validatedFields],
                ])],
            ])
            ->assertStatus(400)
        ;
    }

    public function testNonStringValidatedFieldIsRejected(): void
    {
        $dehydratedProps = $this->dehydrateComponent($this->mountComponent('form_with_collection_type'))->getProps();

        $this->browser()
            ->post('/_components/form_with_collection_type', [
                'body' => ['data' => json_encode([
                    'props' => $dehydratedProps,
                    'updated' => ['validatedFields' => [['blog_post_form.content']]],
                ])],
            ])
            ->assertStatus(400)
        ;
    }

    public function testDataModelAttributeAutomaticallyAdded(): void
    {
        $dehydrated = $this->dehydrateComponent($this->mountComponent('form_with_collection_type'))->getProps();

        $this->browser()
            ->post('/_components/form_with_collection_type', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated,
                    ]),
                ],
            ])
            ->assertElementAttributeContains('form', 'data-model', 'on(change)|*')
        ;
    }

    public function testFormWithLivePropContainingAnEntityImplementingAnInterface(): void
    {
        $user = persist(User::class, ['username' => 'Fabien']);
        self::assertInstanceOf(User::class, $user);
        self::assertEquals(1, $user->id);
        self::assertEquals('Fabien', $user->username);

        $mounted = $this->mountComponent('form_with_user_interface', [
            'user' => $user,
        ]);

        $dehydrated = $this->dehydrateComponent($mounted)->getProps();

        $this->browser()
            ->post('/_components/form_with_user_interface', [
                'body' => [
                    'data' => json_encode([
                        'props' => $dehydrated,
                        'updated' => [
                            'user_form.username' => 'Nicolas',
                            'validatedFields' => ['user_form.username'],
                        ],
                    ]),
                ],
            ])
            ->assertStatus(200)
            ->assertElementAttributeContains('form', 'data-model', 'on(change)|*')
        ;

        refresh($user);
        self::assertEquals(1, $user->id);
        self::assertEquals('Nicolas', $user->username);
    }

    public function testSubmitFormExceptionMessageContainsFieldPathsAndMessages(): void
    {
        $mounted = $this->mountComponent('form_with_collection_type');
        $dehydratedProps = $this->dehydrateComponent($mounted)->getProps();

        $exception = null;

        try {
            $this->browser()
                ->throwExceptions()
                ->post('/_components/form_with_collection_type/save', [
                    'body' => [
                        'data' => json_encode([
                            'props' => $dehydratedProps,
                            'updated' => [
                                'blog_post_form.title' => '',
                                'blog_post_form.content' => 'too short',
                                'blog_post_form.comments' => [['content' => '']],
                            ],
                        ]),
                    ],
                ])
            ;
        } catch (UnprocessableEntityHttpException $e) {
            $exception = $e;
        }

        $this->assertNotNull($exception);
        $this->assertStringContainsString('title', $exception->getMessage());
        $this->assertStringContainsString('content', $exception->getMessage());
        $this->assertStringContainsString('The title field should not be blank', $exception->getMessage());
        $this->assertStringContainsString('The content field is too short', $exception->getMessage());
        $this->assertStringContainsString('blog_post_form.comments.0.content', $exception->getMessage());
        $this->assertStringContainsString('The comment content field should not be blank', $exception->getMessage());
    }
}
