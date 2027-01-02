<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Cropperjs\Tests\Model;

use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\UX\Cropperjs\Intervention\InterventionImage;
use Symfony\UX\Cropperjs\Model\Crop;

/**
 * @internal
 */
class CropTest extends TestCase
{
    private string $testImagePath;

    protected function setUp(): void
    {
        $this->testImagePath = tempnam(sys_get_temp_dir(), 'crop_test_').'.jpg';
        ob_start();
        imagejpeg(imagecreatetruecolor(200, 100), $this->testImagePath);
        ob_end_clean();
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testImagePath)) {
            unlink($this->testImagePath);
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideDrivers(): iterable
    {
        $useClasses = InterventionImage::supportsDriverClasses();

        yield 'gd' => [$useClasses ? GdDriver::class : 'gd'];

        // intervention/image 2 predates ImageMagick 7.1 and its imagick driver decodes images to black
        // against it, so the driver is only exercised from v3 onwards
        if (\extension_loaded('imagick') && $useClasses) {
            yield 'imagick' => [ImagickDriver::class];
        }
    }

    private static function createImageManager(string $driver): ImageManager
    {
        return match (InterventionImage::major()) {
            InterventionImage::V4 => ImageManager::usingDriver($driver),
            InterventionImage::V3 => ImageManager::withDriver($driver),
            default => new ImageManager(['driver' => $driver]),
        };
    }

    /**
     * @param array<string, mixed> $options
     */
    private function createCrop(string $driver, array $options = [], ?string $imagePath = null): Crop
    {
        $crop = new Crop(self::createImageManager($driver), $imagePath ?? $this->testImagePath);

        $crop->setOptions(json_encode($options + [
            'x' => 0,
            'y' => 0,
            'width' => null,
            'height' => null,
            'rotate' => 0,
        ]));

        return $crop;
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageWithRotation(string $driver): void
    {
        $result = $this->createCrop($driver, ['rotate' => 90])->getCroppedImage();

        $image = imagecreatefromstring($result);
        $this->assertSame(100, imagesx($image));
        $this->assertSame(200, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageWithoutRotation(string $driver): void
    {
        $result = $this->createCrop($driver)->getCroppedImage();

        $image = imagecreatefromstring($result);
        $this->assertSame(200, imagesx($image));
        $this->assertSame(100, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageRotatesClockwise(string $driver): void
    {
        // Source: left half red, right half blue (split at x = 100).
        // Cropper.js rotates clockwise for positive degrees, so a 90° rotation
        // moves the left (red) edge to the top and the right (blue) edge to the bottom.
        $source = $this->createTwoColorImage();

        try {
            $result = $this->createCrop($driver, ['rotate' => 90], $source)->getCroppedImage('png');
        } finally {
            unlink($source);
        }

        $image = imagecreatefromstring($result);
        $this->assertSame(100, imagesx($image));
        $this->assertSame(200, imagesy($image));

        $top = imagecolorat($image, 50, 30);
        $this->assertGreaterThan(200, ($top >> 16) & 0xFF, 'Top should be red (clockwise: left edge rotates to the top)');
        $this->assertLessThan(80, $top & 0xFF, 'Top should not be blue');

        $bottom = imagecolorat($image, 50, 170);
        $this->assertGreaterThan(200, $bottom & 0xFF, 'Bottom should be blue (clockwise: right edge rotates to the bottom)');
        $this->assertLessThan(80, ($bottom >> 16) & 0xFF, 'Bottom should not be red');
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageCropsTheRequestedRegion(string $driver): void
    {
        // Source: left half red, right half blue (split at x = 100)
        $source = $this->createTwoColorImage();

        try {
            // The 50x40 region at x=120 sits entirely in the blue (right) half
            $result = $this->createCrop($driver, [
                'x' => 120,
                'y' => 10,
                'width' => 50,
                'height' => 40,
            ], $source)->getCroppedImage('png');
        } finally {
            unlink($source);
        }

        $image = imagecreatefromstring($result);
        $this->assertSame(50, imagesx($image), 'Cropped width should match the requested region width');
        $this->assertSame(40, imagesy($image), 'Cropped height should match the requested region height');

        // Locks the crop(width, height, x, y) argument order: a swapped x/y would land in the red half
        $color = imagecolorat($image, 25, 20);
        $this->assertLessThan(80, ($color >> 16) & 0xFF, 'Red channel should be low (region is in the blue half)');
        $this->assertGreaterThan(200, $color & 0xFF, 'Blue channel should be high (region is in the blue half)');
    }

    #[DataProvider('provideTransformedCrops')]
    public function testGetCroppedImageCropsTheTransformedImage(string $driver, array $options, array $size, array $colors): void
    {
        $source = $this->createFourColorImage();

        try {
            $result = $this->createCrop($driver, $options, $source)->getCroppedImage('png');
        } finally {
            unlink($source);
        }

        $this->assertImage($size, $colors, $result);
    }

    /**
     * @return iterable<string, array{string, array<string, int|float>, array{int, int}, list<string>}>
     */
    public static function provideTransformedCrops(): iterable
    {
        $area = ['x' => 10, 'y' => 20, 'width' => 80, 'height' => 100];
        $leftHalf = ['x' => 0, 'y' => 0, 'width' => 90, 'height' => 100];
        $topHalf = ['x' => 0, 'y' => 0, 'width' => 200, 'height' => 40];
        $center = ['x' => 82, 'y' => 63, 'width' => 60, 'height' => 60];

        foreach (self::provideDrivers() as $name => [$driver]) {
            yield $name.', turned clockwise' => [$driver, $area + ['rotate' => 90], [80, 100], ['blue', 'red', 'yellow', 'green']];
            yield $name.', turned counter-clockwise' => [$driver, $area + ['rotate' => -90], [80, 100], ['green', 'yellow', 'red', 'blue']];
            yield $name.', turned upside down' => [$driver, $leftHalf + ['rotate' => 180], [90, 100], ['yellow', 'yellow', 'green', 'green']];
            yield $name.', mirrored horizontally' => [$driver, $leftHalf + ['scaleX' => -1, 'scaleY' => 1], [90, 100], ['green', 'green', 'yellow', 'yellow']];
            yield $name.', mirrored vertically' => [$driver, $topHalf + ['scaleX' => 1, 'scaleY' => -1], [200, 40], ['blue', 'yellow', 'blue', 'yellow']];
            yield $name.', mirrored, then turned' => [$driver, $area + ['rotate' => 90, 'scaleX' => -1, 'scaleY' => 1], [80, 100], ['yellow', 'green', 'blue', 'red']];
            yield $name.', tilted' => [$driver, $center + ['rotate' => 30], [60, 60], ['red', 'green', 'blue', 'yellow']];
            yield $name.', smaller than a pixel' => [$driver, ['x' => 80, 'y' => 20, 'width' => .3, 'height' => .3, 'rotate' => 90], [1, 1], ['red', 'red', 'red', 'red']];
        }
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageCropsTheImageAsTheBrowserShowsIt(string $driver): void
    {
        if (!\function_exists('exif_read_data')) {
            $this->markTestSkipped('The "exif" extension is required to read the orientation of an image.');
        }

        $source = $this->createFourColorImage(exifOrientation: 6);

        try {
            $result = $this->createCrop($driver, ['x' => 10, 'y' => 20, 'width' => 80, 'height' => 100], $source)->getCroppedImage('png');
        } finally {
            unlink($source);
        }

        $this->assertImage([80, 100], ['blue', 'red', 'yellow', 'green'], $result);
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageFarOutsideOfTheImage(string $driver): void
    {
        $crop = $this->createCrop($driver, [
            'x' => 20000,
            'y' => 20000,
            'width' => 50,
            'height' => 40,
        ]);

        $start = microtime(true);
        $image = imagecreatefromstring($crop->getCroppedImage('png'));

        $this->assertLessThan(1, microtime(true) - $start);
        $this->assertSame(50, imagesx($image));
        $this->assertSame(40, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImagePartlyOutsideOfTheImage(string $driver): void
    {
        $source = $this->createTwoColorImage();

        try {
            // The 50x40 region at x=-25 covers 25 columns of the red (left) half
            $result = $this->createCrop($driver, [
                'x' => -25,
                'y' => 10,
                'width' => 50,
                'height' => 40,
            ], $source)->getCroppedImage('png');
        } finally {
            unlink($source);
        }

        $image = imagecreatefromstring($result);
        $this->assertSame(50, imagesx($image));
        $this->assertSame(40, imagesy($image));

        $color = imagecolorat($image, 40, 20);
        $this->assertGreaterThan(200, ($color >> 16) & 0xFF, 'Red channel should be high (region overlaps the red half)');
        $this->assertLessThan(80, $color & 0xFF, 'Blue channel should be low (region overlaps the red half)');
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageLargerThanTheImage(string $driver): void
    {
        $crop = $this->createCrop($driver, [
            'x' => 0,
            'y' => 0,
            'width' => 10000,
            'height' => 10000,
        ]);

        $start = microtime(true);
        $image = imagecreatefromstring($crop->getCroppedImage('png'));

        $this->assertLessThan(1, microtime(true) - $start);
        $this->assertSame(200, imagesx($image));
        $this->assertSame(100, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageLargerThanTheImageKeepsThePixelsItCovers(string $driver): void
    {
        $source = $this->createTwoColorImage();

        try {
            // The 300x120 region at (-150, -10) covers the columns 0 to 149 of the 200x100 image
            $result = $this->createCrop($driver, [
                'x' => -150,
                'y' => -10,
                'width' => 300,
                'height' => 120,
            ], $source)->getCroppedImage('png');
        } finally {
            unlink($source);
        }

        $image = imagecreatefromstring($result);
        $this->assertSame(200, imagesx($image));
        $this->assertSame(100, imagesy($image));

        $red = imagecolorat($image, 100, 50);
        $this->assertGreaterThan(200, ($red >> 16) & 0xFF, 'The column 50 of the image should be red');
        $this->assertLessThan(80, $red & 0xFF, 'The column 50 of the image should not be blue');

        $blue = imagecolorat($image, 175, 50);
        $this->assertGreaterThan(200, $blue & 0xFF, 'The column 125 of the image should be blue');
        $this->assertLessThan(80, ($blue >> 16) & 0xFF, 'The column 125 of the image should not be red');
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageRespectsMaxSize(string $driver): void
    {
        $crop = $this->createCrop($driver);
        $crop->setCroppedMaxSize(100, 100);

        $image = imagecreatefromstring($crop->getCroppedImage());
        $this->assertSame(100, imagesx($image));
        $this->assertSame(50, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageRespectsMaxSizeWithRotation(string $driver): void
    {
        $crop = $this->createCrop($driver, ['rotate' => 90]);
        $crop->setCroppedMaxSize(100, 50);

        $image = imagecreatefromstring($crop->getCroppedImage());
        $this->assertSame(25, imagesx($image));
        $this->assertSame(50, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedImageEncodesTheRequestedFormat(string $driver): void
    {
        $result = $this->createCrop($driver)->getCroppedImage('png');

        $this->assertSame("\x89PNG", substr($result, 0, 4));
        $this->assertNotFalse(imagecreatefromstring($result));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedThumbnailWithRotation(string $driver): void
    {
        $result = $this->createCrop($driver, ['rotate' => 90])->getCroppedThumbnail(200, 200);

        $image = imagecreatefromstring($result);
        $this->assertSame(100, imagesx($image));
        $this->assertSame(200, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedThumbnailRespectsMaxSizeWithRotation(string $driver): void
    {
        $result = $this->createCrop($driver, ['rotate' => 90])->getCroppedThumbnail(100, 50);

        $image = imagecreatefromstring($result);
        $this->assertSame(25, imagesx($image));
        $this->assertSame(50, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedThumbnailWithoutRotation(string $driver): void
    {
        $result = $this->createCrop($driver)->getCroppedThumbnail(200, 200);

        $image = imagecreatefromstring($result);
        $this->assertSame(200, imagesx($image));
        $this->assertSame(100, imagesy($image));
    }

    #[DataProvider('provideDrivers')]
    public function testGetCroppedThumbnailDownscales(string $driver): void
    {
        $result = $this->createCrop($driver)->getCroppedThumbnail(50, 50);

        $image = imagecreatefromstring($result);
        $this->assertSame(50, imagesx($image));
        $this->assertSame(25, imagesy($image));
    }

    private function createTwoColorImage(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'crop_test_two_color_').'.png';

        $image = imagecreatetruecolor(200, 100);
        imagefilledrectangle($image, 0, 0, 99, 99, imagecolorallocate($image, 255, 0, 0));
        imagefilledrectangle($image, 100, 0, 199, 99, imagecolorallocate($image, 0, 0, 255));
        imagepng($image, $path);

        return $path;
    }

    public function testSetOptionsAcceptsCropperjsOutput(): void
    {
        $crop = new Crop(self::createImageManager(InterventionImage::supportsDriverClasses() ? GdDriver::class : 'gd'), $this->testImagePath);
        $options = ['x' => 10.5, 'y' => 0, 'width' => 100.2, 'height' => 50, 'rotate' => -90, 'scaleX' => 1, 'scaleY' => -1];

        $crop->setOptions(json_encode($options));

        $this->assertSame($options, json_decode($crop->getOptions(), true));
    }

    public function testSetOptionsAcceptsNullDimensions(): void
    {
        $crop = new Crop(self::createImageManager(InterventionImage::supportsDriverClasses() ? GdDriver::class : 'gd'), $this->testImagePath);

        $crop->setOptions('{"x":0,"y":0,"width":null,"height":null,"rotate":0}');

        $this->assertSame(['x' => 0, 'y' => 0, 'width' => null, 'height' => null, 'rotate' => 0], json_decode($crop->getOptions(), true));
    }

    public function testSetOptionsKeepsUnknownKeys(): void
    {
        $crop = new Crop(self::createImageManager(InterventionImage::supportsDriverClasses() ? GdDriver::class : 'gd'), $this->testImagePath);

        $crop->setOptions('{"width":10,"height":10,"x":0,"y":0,"extra":"value"}');

        $this->assertSame('value', json_decode($crop->getOptions(), true)['extra']);
    }

    #[DataProvider('invalidOptionsProvider')]
    public function testSetOptionsRejectsInvalidOptions(string $options): void
    {
        $crop = new Crop(self::createImageManager(InterventionImage::supportsDriverClasses() ? GdDriver::class : 'gd'), $this->testImagePath);

        $this->expectException(\InvalidArgumentException::class);

        $crop->setOptions($options);
    }

    public static function invalidOptionsProvider(): iterable
    {
        yield 'invalid JSON' => ['{not json'];
        yield 'empty string' => [''];
        yield 'JSON null' => ['null'];
        yield 'JSON string' => ['"abc"'];
        yield 'JSON number' => ['42'];
        yield 'JSON boolean' => ['true'];
        yield 'JSON list' => ['[1,2]'];
        yield 'array width' => ['{"width":[1],"height":2}'];
        yield 'object height' => ['{"width":1,"height":{"a":1}}'];
        yield 'string width' => ['{"width":"x","height":2}'];
        yield 'numeric string width' => ['{"width":"10","height":2}'];
        yield 'boolean x' => ['{"width":1,"height":2,"x":true}'];
        yield 'string rotate' => ['{"width":1,"height":2,"rotate":"90"}'];
        yield 'infinite width' => ['{"width":1e999,"height":2}'];
        yield 'infinite scaleX' => ['{"scaleX":-1e999}'];
        yield 'negative width' => ['{"width":-10000,"height":2}'];
        yield 'negative height' => ['{"width":1,"height":-10000}'];
    }

    private function createFourColorImage(?int $exifOrientation = null): string
    {
        $image = imagecreatetruecolor(200, 100);
        imagefilledrectangle($image, 0, 0, 99, 49, imagecolorallocate($image, 255, 0, 0));
        imagefilledrectangle($image, 100, 0, 199, 49, imagecolorallocate($image, 0, 255, 0));
        imagefilledrectangle($image, 0, 50, 99, 99, imagecolorallocate($image, 0, 0, 255));
        imagefilledrectangle($image, 100, 50, 199, 99, imagecolorallocate($image, 255, 255, 0));

        ob_start();
        null === $exifOrientation ? imagepng($image) : imagejpeg($image, null, 100);
        $data = ob_get_clean();

        if (null !== $exifOrientation) {
            // A big-endian TIFF directory with the orientation as its only entry
            $exif = "Exif\0\0MM\0\x2A".pack('NnnnNnnN', 8, 1, 0x0112, 3, 1, $exifOrientation, 0, 0);
            $data = substr($data, 0, 2)."\xFF\xE1".pack('n', \strlen($exif) + 2).$exif.substr($data, 2);
        }

        $path = tempnam(sys_get_temp_dir(), 'crop_test_');
        file_put_contents($path, $data);

        return $path;
    }

    private function assertImage(array $size, array $cornerColors, string $data): void
    {
        $image = imagecreatefromstring($data);
        imagepalettetotruecolor($image);
        $corners = [];
        foreach ([[0, 0], [$size[0] - 1, 0], [0, $size[1] - 1], [$size[0] - 1, $size[1] - 1]] as [$x, $y]) {
            $color = $x < imagesx($image) && $y < imagesy($image) ? imagecolorat($image, $x, $y) : null;
            $corners[] = null === $color ? 'outside' : match ([($color >> 16 & 0xFF) > 127, ($color >> 8 & 0xFF) > 127, ($color & 0xFF) > 127]) {
                [true, false, false] => 'red',
                [false, true, false] => 'green',
                [false, false, true] => 'blue',
                [true, true, false] => 'yellow',
                default => \sprintf('#%06x', $color & 0xFFFFFF),
            };
        }

        $this->assertSame([$size, $cornerColors], [[imagesx($image), imagesy($image)], $corners]);
    }
}
