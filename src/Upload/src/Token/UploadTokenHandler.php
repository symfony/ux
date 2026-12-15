<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Upload\Token;

use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\UX\Upload\Exception\UploadException;
use Symfony\UX\Upload\Security\AnonymousUploadContextResolver;
use Symfony\UX\Upload\Security\UploadContext;
use Symfony\UX\Upload\Security\UploadContextResolverInterface;
use Symfony\UX\Upload\Storage\StorageInterface;
use Symfony\UX\Upload\Upload\UploadedFile;
use Symfony\UX\Upload\Upload\UploadedFileAccess;

/**
 * Signs immutable completed-upload metadata without reading stored bytes.
 *
 * @author Simon André <smn.andre@gmail.com>
 */
final class UploadTokenHandler
{
    private const int MAX_TOKEN_LENGTH = 8192;
    private readonly UploadedFileAccess $access;

    public function __construct(
        private readonly UriSigner $signer,
        StorageInterface|UploadedFileAccess $access,
        private readonly int $ttl = 86400,
        private readonly UploadContextResolverInterface $contextResolver = new AnonymousUploadContextResolver(),
        private readonly string $completedPrefix = '.tmp/completed',
    ) {
        $this->access = $access instanceof UploadedFileAccess ? $access : new UploadedFileAccess($access);
        $prefix = trim($this->completedPrefix, '/');
        if ('' === $prefix
            || str_starts_with($this->completedPrefix, '/')
            || str_contains($this->completedPrefix, "\0")
            || \in_array('..', explode('/', $prefix), true)
        ) {
            throw new \InvalidArgumentException('The completed upload prefix must be a non-empty relative storage path without ".." segments.');
        }
        if ($this->ttl < 1) {
            throw new \InvalidArgumentException('The upload token TTL must be greater than zero.');
        }
    }

    public function generate(UploadedFile $upload, ?UploadContext $context = null): string
    {
        $context ??= $this->contextResolver->resolve();
        if (!$context->matches($upload->getOwnerId(), $upload->getTenantId(), $upload->getFieldName())) {
            throw new UploadException('Cannot issue a token for a completed upload owned by another upload context.');
        }
        $this->assertTemporaryPath($upload->getStoragePath());

        $tokenExpiresAt = min($upload->getExpiresAt()->getTimestamp(), time() + $this->ttl);

        return substr($this->signer->sign('?'.http_build_query(array_filter([
            'k' => 'u',
            'i' => $upload->getId(),
            'u' => $upload->getUploaderName(),
            'p' => $upload->getStoragePath(),
            'f' => $upload->getClientOriginalName(),
            'm' => $upload->getMimeType(),
            's' => $upload->getSize(),
            'c' => $upload->getCreatedAt()->getTimestamp(),
            'e' => $upload->getExpiresAt()->getTimestamp(),
            'x' => $tokenExpiresAt,
            'h' => $upload->getChecksum(),
            'a' => $upload->getChecksumAlgorithm(),
            'o' => $upload->getOwnerId(),
            't' => $upload->getTenantId(),
            'd' => $upload->getFieldName(),
        ], static fn (mixed $value): bool => null !== $value)), $tokenExpiresAt), 1);
    }

    public function resolve(?string $token, ?UploadContext $context = null): ?UploadedFile
    {
        return $this->resolveToken($token, $context, false);
    }

    /**
     * Resolve a token for an explicitly authorized non-Form target.
     *
     * Live Component targets replace the Form field binding with their
     * #[UploadTarget] allow-list. Owner and tenant binding remain mandatory.
     * An upload made without the policy of a field is refused, since the
     * limits of that field were not applied to it.
     */
    public function resolveForLiveTarget(?string $token, ?string $uploader = null, ?string $fieldName = null): ?UploadedFile
    {
        $upload = $this->resolveToken($token, null, true);
        if (null === $upload || null === $upload->getFieldName()) {
            return null;
        }
        if (null !== $uploader && !hash_equals($uploader, $upload->getUploaderName())) {
            return null;
        }
        if (null !== $fieldName && !hash_equals($fieldName, $upload->getFieldName())) {
            return null;
        }

        return $upload;
    }

    private function resolveToken(?string $token, ?UploadContext $context, bool $acceptAnyField): ?UploadedFile
    {
        if (null === $token || '' === $token || \strlen($token) > self::MAX_TOKEN_LENGTH || !$this->signer->check('?'.$token)) {
            return null;
        }

        parse_str($token, $parsedPayload);
        // UriSigner checks its own reading of the token, which differs from parse_str() on control characters
        if (http_build_query($parsedPayload, '', '&') !== $token) {
            return null;
        }
        $payload = [];
        foreach ($parsedPayload as $key => $value) {
            if (!\is_string($key) || !\is_string($value)) {
                return null;
            }
            $payload[$key] = $value;
        }
        if (!$this->hasRequiredPayload($payload)) {
            return null;
        }

        $expiresAt = (int) $payload['e'];
        if ($expiresAt < time() || (int) $payload['x'] < time()) {
            return null;
        }
        $path = $payload['p'];
        if (!$this->isTemporaryPath($path)) {
            return null;
        }

        $ownerId = $this->nullableString($payload, 'o');
        $tenantId = $this->nullableString($payload, 't');
        $fieldName = $this->nullableString($payload, 'd');
        $context ??= $this->contextResolver->resolve();
        if ($acceptAnyField) {
            $context = new UploadContext($context->ownerId, $context->tenantId, $fieldName);
        }
        if (!$context->matches($ownerId, $tenantId, $fieldName)) {
            return null;
        }

        $checksum = $this->nullableString($payload, 'h');
        $checksumAlgorithm = $this->nullableString($payload, 'a');
        if ((null === $checksum) !== (null === $checksumAlgorithm)) {
            return null;
        }

        try {
            return new UploadedFile(
                id: $payload['i'],
                uploader: $payload['u'],
                path: $path,
                originalName: $payload['f'],
                mimeType: $payload['m'],
                size: (int) $payload['s'],
                createdAt: new \DateTimeImmutable()->setTimestamp((int) $payload['c']),
                expiresAt: new \DateTimeImmutable()->setTimestamp($expiresAt),
                checksum: $checksum,
                checksumAlgorithm: $checksumAlgorithm,
                ownerId: $ownerId,
                tenantId: $tenantId,
                fieldName: $fieldName,
                access: $this->access,
            );
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function hasRequiredPayload(array $payload): bool
    {
        // All three token types are signed by the same uri_signer, so each payload
        // carries its own kind: a token cannot be replayed as another type.
        if ('u' !== ($payload['k'] ?? null)) {
            return false;
        }
        foreach (['i', 'u', 'p', 'f', 'm', 's', 'c', 'e', 'x'] as $key) {
            if (!isset($payload[$key]) || !\is_string($payload[$key]) || '' === $payload[$key]) {
                return false;
            }
        }

        return ctype_digit($payload['s']) && ctype_digit($payload['c']) && ctype_digit($payload['e']) && ctype_digit($payload['x']);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function nullableString(array $payload, string $key): ?string
    {
        return isset($payload[$key]) && \is_string($payload[$key]) && '' !== $payload[$key] ? $payload[$key] : null;
    }

    private function assertTemporaryPath(string $path): void
    {
        if (!$this->isTemporaryPath($path)) {
            throw new UploadException(\sprintf('Completed upload path "%s" is outside UX Upload temporary storage.', $path));
        }
    }

    private function isTemporaryPath(string $path): bool
    {
        $prefix = trim($this->completedPrefix, '/').'/';
        if (!str_starts_with($path, $prefix) || str_contains($path, "\0")) {
            return false;
        }

        // Flysystem reads "\" as a separator too
        $segments = explode('/', strtr(substr($path, \strlen($prefix)), '\\', '/'));

        return !array_intersect($segments, ['', '.', '..']);
    }
}
