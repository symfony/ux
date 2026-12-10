<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Recipe;

use PHPUnit\Framework\TestCase;
use Symfony\UX\Toolkit\File;
use Symfony\UX\Toolkit\Recipe\Recipe;
use Symfony\UX\Toolkit\Recipe\RecipeManifest;
use Symfony\UX\Toolkit\Recipe\RecipeType;

final class RecipeTest extends TestCase
{
    public function testShouldFailWhenPathIsNotAbsolute(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Kit path "relative/path" is not absolute.');

        new Recipe('test-recipe', 'relative/path', new RecipeManifest(
            type: RecipeType::Component,
            name: 'Test Recipe',
            copyFiles: [],
        ));
    }

    public function testShouldFailWhenInvalidCopyFiles(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Copy file destination "/" must be a relative path.');

        new Recipe('test-recipe', __DIR__.'/../../kits/shadcn/Table', new RecipeManifest(
            type: RecipeType::Component,
            name: 'Test Recipe',
            copyFiles: [
                'templates/' => '/',
            ],
        ));
    }

    public function testGetCopyFiles(): void
    {
        $recipe = new Recipe('test-recipe', __DIR__.'/../../kits/shadcn/table', new RecipeManifest(
            type: RecipeType::Component,
            name: 'Test Recipe',
            copyFiles: [
                'templates/' => 'templates/',
            ],
        ));

        $this->assertEquals([
            new File('templates/components/Table.html.twig', 'templates/components/Table.html.twig'),
            new File('templates/components/Table/Body.html.twig', 'templates/components/Table/Body.html.twig'),
            new File('templates/components/Table/Caption.html.twig', 'templates/components/Table/Caption.html.twig'),
            new File('templates/components/Table/Cell.html.twig', 'templates/components/Table/Cell.html.twig'),
            new File('templates/components/Table/Footer.html.twig', 'templates/components/Table/Footer.html.twig'),
            new File('templates/components/Table/Head.html.twig', 'templates/components/Table/Head.html.twig'),
            new File('templates/components/Table/Header.html.twig', 'templates/components/Table/Header.html.twig'),
            new File('templates/components/Table/Row.html.twig', 'templates/components/Table/Row.html.twig'),
        ], iterator_to_array($recipe->getFiles()));
    }

    public function testGetCopyFilesWithDifferentDestDir(): void
    {
        $recipe = new Recipe('test-recipe', __DIR__.'/../../kits/shadcn/table', new RecipeManifest(
            type: RecipeType::Component,
            name: 'Test Recipe',
            copyFiles: [
                'templates/' => 'dest-templates/',
            ],
        ));

        $this->assertEquals([
            new File('templates/components/Table.html.twig', 'dest-templates/components/Table.html.twig'),
            new File('templates/components/Table/Body.html.twig', 'dest-templates/components/Table/Body.html.twig'),
            new File('templates/components/Table/Caption.html.twig', 'dest-templates/components/Table/Caption.html.twig'),
            new File('templates/components/Table/Cell.html.twig', 'dest-templates/components/Table/Cell.html.twig'),
            new File('templates/components/Table/Footer.html.twig', 'dest-templates/components/Table/Footer.html.twig'),
            new File('templates/components/Table/Head.html.twig', 'dest-templates/components/Table/Head.html.twig'),
            new File('templates/components/Table/Header.html.twig', 'dest-templates/components/Table/Header.html.twig'),
            new File('templates/components/Table/Row.html.twig', 'dest-templates/components/Table/Row.html.twig'),
        ], iterator_to_array($recipe->getFiles()));
    }

    public function testGetDescriptionReadsTheReadmeFirstParagraph(): void
    {
        $manifest = new RecipeManifest(RecipeType::Component, 'Alert', []);

        $withReadme = new Recipe('alert', __DIR__, $manifest, doc: "# Alert\n\nDisplays a callout for user attention.\n\n::: example Demo");
        $this->assertSame('Displays a callout for user attention.', $withReadme->getDescription());

        $this->assertNull(new Recipe('alert', __DIR__, $manifest)->getDescription());
        $this->assertNull(new Recipe('alert', __DIR__, $manifest, doc: "# Alert\n\n::: example Demo")->getDescription());
    }

    public function testGetExamplesReturnsPreviewBlocksOnly(): void
    {
        $doc = <<<'MD'
            # Avatar

            A description.

            ```twig
            <twig:Avatar size="sm | md" />
            ```

            ```twig {"preview":true, "height":"150px"}
            <twig:Avatar><twig:Avatar:Image src="x.png" /></twig:Avatar>
            ```
            MD;

        $recipe = new Recipe('avatar', __DIR__, new RecipeManifest(
            type: RecipeType::Component,
            name: 'avatar',
            copyFiles: [],
        ), doc: $doc);

        $examples = $recipe->getExamples();

        $this->assertCount(1, $examples);
        $this->assertSame('default', $examples[0]['id']);
        $this->assertSame('twig', $examples[0]['language']);
        $this->assertSame('<twig:Avatar><twig:Avatar:Image src="x.png" /></twig:Avatar>', $examples[0]['code']);
        $this->assertFalse($examples[0]['options']->collapseClass);
    }

    public function testGetExamplesIsEmptyWithoutDoc(): void
    {
        $recipe = new Recipe('x', __DIR__, new RecipeManifest(
            type: RecipeType::Component,
            name: 'x',
            copyFiles: [],
        ));
        $this->assertSame([], $recipe->getExamples());
    }

    public function testGetExamplesNamesEachExampleAfterTheHeadingAboveIt(): void
    {
        $doc = <<<'MD'
            # Alert Dialog

            A description.

            ```twig {"preview":true}
            <twig:AlertDialog />
            ```

            ## Examples

            ### Small with Media

            ```twig {"preview":true}
            <twig:AlertDialog size="sm" />
            ```

            #### Delay duration

            ```twig {"preview":true}
            <twig:AlertDialog delay="500" />
            ```
            MD;

        $examples = $this->createRecipeWithDoc($doc)->getExamples();

        $this->assertSame(['default', 'small-with-media', 'delay-duration'], array_column($examples, 'id'));
    }

    public function testGetExamplesNamesAnExampleWithoutHeadingDefault(): void
    {
        $doc = <<<'MD'
            ```twig {"preview":true}
            <twig:Badge />
            ```
            MD;

        $examples = $this->createRecipeWithDoc($doc)->getExamples();

        $this->assertSame(['default'], array_column($examples, 'id'));
    }

    public function testGetExamplesKeepsIdsUniqueWithinARecipe(): void
    {
        $doc = <<<'MD'
            ### Sizes

            ```twig {"preview":true}
            <twig:Badge size="sm" />
            ```

            ```twig {"preview":true}
            <twig:Badge size="lg" />
            ```

            ### Sizes 2

            ```twig {"preview":true}
            <twig:Badge size="xl" />
            ```
            MD;

        $examples = $this->createRecipeWithDoc($doc)->getExamples();

        $this->assertSame(['sizes', 'sizes-2', 'sizes-2-2'], array_column($examples, 'id'));
    }

    public function testGetExamplesIgnoresHeadingLikeLinesInsideCodeBlocks(): void
    {
        $doc = <<<'MD'
            ### Install

            ```bash
            # Run this first
            composer require foo
            ```

            ```twig {"preview":true}
            <twig:Badge />
            ```
            MD;

        $examples = $this->createRecipeWithDoc($doc)->getExamples();

        $this->assertSame(['install'], array_column($examples, 'id'));
    }

    public function testGetExamplesFallsBackToDefaultWhenAHeadingHasNoSluggableCharacter(): void
    {
        $doc = <<<'MD'
            ### !!!

            ```twig {"preview":true}
            <twig:Badge />
            ```
            MD;

        $examples = $this->createRecipeWithDoc($doc)->getExamples();

        $this->assertSame(['default'], array_column($examples, 'id'));
    }

    private function createRecipeWithDoc(string $doc): Recipe
    {
        $manifest = new RecipeManifest(
            type: RecipeType::Component,
            name: 'x',
            copyFiles: [],
        );

        return new Recipe('x', __DIR__, $manifest, doc: $doc);
    }

    public function testShouldFailWhenTheNameContainsAControlCharacter(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid recipe name "button\x1B[8m".');

        new Recipe("button\e[8m", __DIR__, new RecipeManifest(
            type: RecipeType::Component,
            name: 'Button',
            copyFiles: [],
        ));
    }
}
