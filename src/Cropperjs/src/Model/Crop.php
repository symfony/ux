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

use Intervention\Image\Direction;
use Intervention\Image\ImageManager;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\UX\Cropperjs\Intervention\InterventionImage;

/**
 * @author Titouan Galopin <galopintitouan@gmail.com>
 *
 * @final
 */
class Crop
{
    private ImageManager $imageManager;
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

    public function getCroppedThumbnail(int $maxWidth, int $maxHeight, string $format = 'jpg', int $quality = 80): string
    {
        $image = $this->createCroppedImage($maxWidth, $maxHeight);

        $this->scaleDown($image, $maxWidth, $maxHeight);

        return $this->encode($image, $format, $quality);
    }

    public function getCroppedImage(string $format = 'jpg', int $quality = 80): string
    {
        $image = $this->createCroppedImage($this->maxWidth, $this->maxHeight);

        // Max size
        if ($this->maxWidth && $this->maxHeight) {
            $this->scaleDown($image, $this->maxWidth, $this->maxHeight);
        }

        return $this->encode($image, $format, $quality);
    }

    /**
     * @return \Intervention\Image\Image|\Intervention\Image\Interfaces\ImageInterface
     */
    private function createCroppedImage(?int $maxWidth, ?int $maxHeight): object
    {
        $binary = file_get_contents($this->filename);

        $image = match (InterventionImage::major()) {
            InterventionImage::V4 => $this->imageManager->decodeBinary($binary),
            InterventionImage::V3 => $this->imageManager->read($binary),
            default => $this->imageManager->make($binary),
        };

        // Browsers apply the EXIF orientation, and so do v3 and v4 when they decode the image, but v2 only reads it from the original file
        if (InterventionImage::V2 === InterventionImage::major() && \function_exists('exif_read_data')) {
            $image->setFileInfoFromPath($this->filename)->orientate();
        }

        // cropper.js mirrors the image, then rotates it, and the cropped area is relative to the result
        $this->mirror($image);

        if (!empty($this->options['rotate'])) {
            $this->rotateAndCrop($image, $maxWidth, $maxHeight);

            return $image;
        }

        // Crop
        if ($this->options['width'] && $this->options['height']) {
            [$x, $width] = self::boundToTheImage($this->options['x'] ?? 0, $this->options['width'], $image->width());
            [$y, $height] = self::boundToTheImage($this->options['y'] ?? 0, $this->options['height'], $image->height());

            $image->crop($width, $height, $x, $y);
        }

        return $image;
    }

    /**
     * Intervention Image allocates the cropped area at its full size, and its GD driver iterates over the distance to it.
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

        // Beyond these bounds, the cropped area covers no pixel of the image
        $offset = max(-$size, min($imageSize, $offset));

        return [(int) round($offset), max(1, (int) round($size))];
    }

    private function scaleDown(object $image, int $maxWidth, int $maxHeight): void
    {
        if (InterventionImage::V2 === InterventionImage::major()) {
            $image->resize($maxWidth, $maxHeight, static function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            return;
        }

        $image->scaleDown($maxWidth, $maxHeight);
    }

    private function rotate(object $image): void
    {
        // v2 and v3 hand the angle straight to imagerotate(), which turns counter-clockwise, while v4
        // negates it internally and so already turns clockwise like cropper.js does
        $image->rotate(
            InterventionImage::V4 === InterventionImage::major()
                ? $this->options['rotate']
                : -1 * $this->options['rotate']
        );

        // The imagick driver of v2 crops relatively to the virtual canvas, which the rotation moves
        if (InterventionImage::V2 === InterventionImage::major() && $image->getCore() instanceof \Imagick) {
            $image->getCore()->setImagePage(0, 0, 0, 0);
        }
    }

    private function encode(object $image, string $format, int $quality): string
    {
        return match (InterventionImage::major()) {
            InterventionImage::V4 => (string) $image->encodeUsingFileExtension($format, quality: $quality),
            InterventionImage::V3 => (string) $image->encodeByExtension($format, quality: $quality),
            default => (string) $image->encode($format, $quality)->getEncoded(),
        };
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

        foreach (['width', 'height'] as $key) {
            if (isset($decoded[$key]) && $decoded[$key] < 0) {
                throw new \InvalidArgumentException(\sprintf('The crop option "%s" must not be negative.', $key));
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

    private function mirror(object $image): void
    {
        $major = InterventionImage::major();

        if (($this->options['scaleX'] ?? 1) < 0) {
            match ($major) {
                InterventionImage::V4 => $image->flip(Direction::HORIZONTAL),
                InterventionImage::V3 => $image->flop(),
                default => $image->flip('h'),
            };
        }

        if (($this->options['scaleY'] ?? 1) < 0) {
            match ($major) {
                InterventionImage::V4 => $image->flip(Direction::VERTICAL),
                InterventionImage::V3 => $image->flip(),
                default => $image->flip('v'),
            };
        }
    }

    /**
     * Only rotates the part of the image that contains the cropped area, already scaled down, as rotating an image can take three times its memory.
     */
    private function rotateAndCrop(object $image, ?int $maxWidth, ?int $maxHeight): void
    {
        $cos = cos(deg2rad($this->options['rotate']));
        $sin = sin(deg2rad($this->options['rotate']));
        $rotatedWidth = abs($image->width() * $cos) + abs($image->height() * $sin);
        $rotatedHeight = abs($image->width() * $sin) + abs($image->height() * $cos);

        [$x, $width, $y, $height] = [0, (int) round($rotatedWidth), 0, (int) round($rotatedHeight)];
        if ($this->options['width'] && $this->options['height']) {
            [$x, $width] = self::boundToTheImage($this->options['x'] ?? 0, $this->options['width'], $width);
            [$y, $height] = self::boundToTheImage($this->options['y'] ?? 0, $this->options['height'], $height);
        }

        $scale = $maxWidth && $maxHeight ? min(1, $maxWidth / $width, $maxHeight / $height) : 1;
        // Unless the angle is a right one, the drivers rotate the image a few pixels off its center
        $margin = fmod($this->options['rotate'], 90) ? 10 / $scale : 0;

        // The part of the original image, around the center of the cropped area
        $centerX = $x + ($width - $rotatedWidth) / 2;
        $centerY = $y + ($height - $rotatedHeight) / 2;
        [$partX, $partWidth] = self::cutAxis($centerX * $cos + $centerY * $sin, abs($width * $cos) + abs($height * $sin) + 2 * $margin, $image->width());
        [$partY, $partHeight] = self::cutAxis($centerY * $cos - $centerX * $sin, abs($width * $sin) + abs($height * $cos) + 2 * $margin, $image->height());

        // The distance from the center of the rotated part to the one of the cropped area
        $fromPartX = $partX + ($partWidth - $image->width()) / 2;
        $fromPartY = $partY + ($partHeight - $image->height()) / 2;
        $distanceX = $centerX - $fromPartX * $cos + $fromPartY * $sin;
        $distanceY = $centerY - $fromPartX * $sin - $fromPartY * $cos;

        $image->crop($partWidth, $partHeight, $partX, $partY);
        if ($scale < 1) {
            $image->resize(max(1, (int) round($partWidth * $scale)), max(1, (int) round($partHeight * $scale)));
        }
        $this->rotate($image);

        $width = max(1, (int) round($width * $scale));
        $height = max(1, (int) round($height * $scale));
        $image->crop(
            $width,
            $height,
            (int) round(($image->width() - $width) / 2 + $distanceX * $scale),
            (int) round(($image->height() - $height) / 2 + $distanceY * $scale),
        );
    }

    /**
     * @param float $center The distance from the center of the image
     *
     * @return array{int, int} The offset and the size of the part of the image, on one axis
     */
    private static function cutAxis(float $center, float $size, int $imageSize): array
    {
        $start = max(0, min($imageSize - 1, (int) round(($imageSize - $size) / 2 + $center)));
        $end = max($start + 1, min($imageSize, (int) round(($imageSize + $size) / 2 + $center)));

        return [$start, $end - $start];
    }
}
