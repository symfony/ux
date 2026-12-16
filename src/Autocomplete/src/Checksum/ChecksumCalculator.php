<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Autocomplete\Checksum;

/** @internal */
class ChecksumCalculator
{
    public function __construct(private readonly string $secret)
    {
    }

    /**
     * @param string $path The path of the endpoint the data is signed for
     */
    public function calculateForArray(array $data, string $path): string
    {
        // checked here rather than in the constructor, so that forms work without a secret as long as they have no extra options
        if ('' === $this->secret) {
            throw new \LogicException('A non-empty secret is required to compute the checksum of the extra options.');
        }

        $this->sortKeysRecursively($data);

        return base64_encode(hash_hmac('sha256', $path."\0".json_encode($data, \JSON_PRESERVE_ZERO_FRACTION), $this->secret, true));
    }

    private function sortKeysRecursively(array &$data): void
    {
        foreach ($data as &$value) {
            if (\is_array($value)) {
                $this->sortKeysRecursively($value);
            }
        }
        ksort($data);
    }
}
