<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Util;

use Doctrine\Common\Collections\Collection;
use Symfony\UX\LiveComponent\Hydration\DoctrineEntityHydrationExtension;
use Symfony\UX\LiveComponent\Hydration\HydrationExtensionInterface;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadata;

/**
 * Calculates a fingerprint that is unique to the original input props passed
 * into the component and that also set props that "accept updates from parent".
 *
 * This is used for child components, to determine when the parent has changed
 * certain props that should trigger the child to re-render.
 *
 * @author Ryan Weaver <ryan@symfonycasts.com>
 *
 * @internal
 */
final class FingerprintCalculator
{
    /**
     * @param iterable<HydrationExtensionInterface> $hydrationExtensions
     */
    public function __construct(
        #[\SensitiveParameter] private string $secret,
        private iterable $hydrationExtensions = [],
    ) {
        if (!$secret) {
            throw new \InvalidArgumentException('A non-empty secret is required.');
        }
    }

    public function calculateFingerprint(array $inputProps, LiveComponentMetadata $liveMetadata): string
    {
        $fingerprintProps = $liveMetadata->getOnlyPropsThatAcceptUpdatesFromParent($inputProps);

        if (0 === \count($fingerprintProps)) {
            return '';
        }

        return base64_encode(hash_hmac('sha256', serialize($this->normalize($fingerprintProps)), $this->secret, true));
    }

    /**
     * Replaces entities by their fields and by the identifier of their to-one associations.
     *
     * The fingerprint is sent to the browser, so it shouldn't depend on what the entity
     * manager has loaded, like the state of associated entities.
     *
     * @param array<int, true> $parents
     */
    private function normalize(mixed $value, array $parents = []): mixed
    {
        if ($value instanceof Collection) {
            $value = $value->toArray();
        }

        if (\is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = $this->normalize($v, $parents);
            }

            return $value;
        }

        if (!\is_object($value) || $value instanceof \UnitEnum) {
            return $value;
        }

        if (isset($parents[$id = spl_object_id($value)])) {
            return $value::class;
        }

        foreach ($this->hydrationExtensions as $extension) {
            if (!$extension->supports($value::class)) {
                continue;
            }

            if ($extension instanceof DoctrineEntityHydrationExtension) {
                return $this->normalize($extension->dehydrateForFingerprint($value), $parents + [$id => true]);
            }

            return $extension->dehydrate($value);
        }

        if (method_exists($value, '__serialize')) {
            $data = $value->__serialize();
        } elseif (method_exists($value, '__sleep')) {
            return $value;
        } else {
            $data = (array) $value;
        }

        return [$value::class, $this->normalize($data, $parents + [$id => true])];
    }
}
