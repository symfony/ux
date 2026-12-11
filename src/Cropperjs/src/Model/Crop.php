<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Cropperjs\Model;

use Intervention\Image\Constraint;
use Intervention\Image\Image;
use Intervention\Image\ImageManager;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @author Titouan Galopin <galopintitouan@gmail.com>
 *
 * @final
 */
class Crop
{
    private $imageManager;
    private $filename;

    /**
     * @var int|null
     */
    private $maxWidth;

    /**
     * @var int|null
     */
    private $maxHeight;

    /**
     * @Assert\NotBlank()
     *
     * @Assert\Type("array")
     */
    private $options = [
        'x' => 0,
        'y' => 0,
        'width' => null,
        'height' => null,
        'rotate' => 0,
    ];

    public function __construct(ImageManager $imageManager, string $filename)
    {
        $this->imageManager = $imageManager;
        $this->filename = $filename;
    }

    public function getCroppedThumbnail(int $maxWidth, int $maxHeight, string $format = 'jpg', int $quality = 80, bool $applyRotation = false): string
    {
        if (\func_num_args() < 5 || false === $applyRotation) {
            trigger_deprecation('symfony/ux-cropperjs', '2.34', 'Not passing "true" to the "$applyRotation" argument of "%s()" is deprecated. Rotation will be applied by default in Symfony UX 3.0.', __METHOD__);
        }
        $image = $this->createCroppedImage();

        $image->resize($maxWidth, $maxHeight, static function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        if ($applyRotation && !empty($this->options['rotate'])) {
            $image->rotate(-1 * $this->options['rotate']);
        }

        $image->encode($format, $quality);

        return $image->getEncoded();
    }

    public function getCroppedImage(string $format = 'jpg', int $quality = 80, bool $applyRotation = false): string
    {
        if (\func_num_args() < 3 || false === $applyRotation) {
            trigger_deprecation('symfony/ux-cropperjs', '2.34', 'Not passing "true" to the "$applyRotation" argument of "%s()" is deprecated. Rotation will be applied by default in Symfony UX 3.0.', __METHOD__);
        }
        $image = $this->createCroppedImage();

        // Max size
        if ($this->maxWidth && $this->maxHeight) {
            $image->resize($this->maxWidth, $this->maxHeight, static function (Constraint $constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        if ($applyRotation && !empty($this->options['rotate'])) {
            $image->rotate(-1 * $this->options['rotate']);
        }

        $image->encode($format, $quality);

        return $image->getEncoded();
    }

    private function createCroppedImage(): Image
    {
        $image = $this->imageManager->make(file_get_contents($this->filename));

        // Crop
        if ($this->options['width'] && $this->options['height']) {
            [$x, $width] = self::boundToTheImage($this->options['x'] ?? 0, $this->options['width'], $image->width());
            [$y, $height] = self::boundToTheImage($this->options['y'] ?? 0, $this->options['height'], $image->height());

            $image->crop($width, $height, $x, $y);
        }

        return $image;
    }

    /**
     * Intervention Image allocates the cropped area at its full size.
     *
     * @return array{int, int} The offset and the size of the cropped area on one axis
     */
    private static function boundToTheImage(int|float $offset, int|float $size, int $imageSize): array
    {
        if ($size > $imageSize) {
            // Keep the pixels of the image that the area covers, without the empty space around them
            $offset = $offset < 0 ? min(0, $offset + $size - $imageSize) : $offset;
            $size = $imageSize;
        }

        return [(int) round($offset), (int) round($size)];
    }

    public function getOptions(): string
    {
        return json_encode($this->options);
    }

    /**
     * @return $this
     */
    public function setOptions(string $options): self
    {
        $decoded = json_decode($options, true);

        if (!\is_array($decoded) || ($decoded && array_is_list($decoded))) {
            throw new \InvalidArgumentException('The crop options must be a JSON object.');
        }

        foreach (['x', 'y', 'width', 'height', 'rotate', 'scaleX', 'scaleY'] as $key) {
            if (isset($decoded[$key]) && (!\is_int($decoded[$key]) && !\is_float($decoded[$key]) || !is_finite($decoded[$key]))) {
                throw new \InvalidArgumentException(\sprintf('The crop option "%s" must be a finite number.', $key));
            }
        }

        $this->options = $decoded;

        return $this;
    }

    /**
     * @return $this
     */
    public function setDefaultOptions(array $options): self
    {
        foreach ($this->options as $key => $defaultValue) {
            if (isset($options[$key])) {
                $this->options[$key] = $options[$key];
            }
        }

        return $this;
    }

    /**
     * @return $this
     */
    public function setCroppedMaxSize(int $maxWidth, int $maxHeight): self
    {
        $this->maxWidth = $maxWidth;
        $this->maxHeight = $maxHeight;

        return $this;
    }
}
