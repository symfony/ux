<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Upload\Tests\Policy;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\UX\Upload\Policy\UploadPolicy;
use Symfony\UX\Upload\Policy\UploadPolicySigner;

#[CoversClass(UploadPolicySigner::class)]
#[CoversClass(UploadPolicy::class)]
final class UploadPolicySignerTest extends TestCase
{
    public function testResolveRejectsATokenSignedForAnotherType(): void
    {
        $uriSigner = new UriSigner('secret');
        // Every key a policy needs, a valid signature, the same secret: only the
        // kind differs. Without the discriminator this would resolve.
        $payload = [
            'k' => 'r',
            'u' => 'documents',
            's' => '1000',
            't' => '',
            'n' => '2',
            'f' => '',
            'e' => (string) (time() + 3600),
        ];
        $token = substr($uriSigner->sign('?'.http_build_query($payload), (int) $payload['e']), 1);

        self::assertNull(new UploadPolicySigner($uriSigner)->resolve($token));
    }

    public function testRoundTrip(): void
    {
        $signer = new UploadPolicySigner(new UriSigner('secret'));

        $policy = $signer->resolve($signer->issue('documents', 1000, ['application/pdf', 'image/*'], 2, 'profile.documents'));

        self::assertNotNull($policy);
        self::assertSame('documents', $policy->uploader);
        self::assertSame(1000, $policy->maxSize);
        self::assertTrue($policy->allows('image/png'));
        self::assertFalse($policy->allows('text/plain'));
        self::assertSame(2, $policy->maxFiles);
        self::assertSame('profile.documents', $policy->fieldName);
        self::assertSame('documents', $policy->getUploaderName());
        self::assertSame(1000, $policy->getMaxSize());
        self::assertSame(['application/pdf', 'image/*'], $policy->getAllowedTypes());
        self::assertSame(2, $policy->getMaxFiles());
        self::assertGreaterThan(time(), $policy->getExpiresAt());
        self::assertSame('profile.documents', $policy->getFieldName());
    }

    public function testTamperedAndExpiredPoliciesAreRejected(): void
    {
        self::assertNull(new UploadPolicySigner(new UriSigner('secret'))->resolve('invalid'));

        $signer = new UploadPolicySigner(new UriSigner('secret'), -1);
        self::assertNull($signer->resolve($signer->issue('default', 10, [], 1)));
    }

    public function testSignedMalformedPolicyIsRejected(): void
    {
        $expiresAt = time() + 60;
        $uriSigner = new UriSigner('secret');
        $signer = new UploadPolicySigner($uriSigner);
        $wellFormed = substr($uriSigner->sign('?k=p&u=default&s=10&t=&n=1&f=&e='.$expiresAt, $expiresAt), 1);
        $malformed = substr($uriSigner->sign('?k=p&u=default&s[]=10&t=&n=1&f=&e='.$expiresAt, $expiresAt), 1);

        self::assertNotNull($signer->resolve($wellFormed));
        self::assertNull($signer->resolve($malformed));
    }

    public function testPolicyThatIsNotInTheFormItWasIssuedIsRejected(): void
    {
        $uriSigner = new UriSigner('secret');
        $signer = new UploadPolicySigner($uriSigner);
        $token = $signer->issue('documents', 1000, ['application/pdf'], 1, 'profile.documents');
        $edited = http_build_query(['k' => 'p', 'u' => 'documents', 's' => 1000, 't' => '', 'n' => 1, 'f' => 'profile.documents', 'e' => time() + 3600]);

        self::assertTrue($uriSigner->check('?'.$edited."&\0".substr($token, 1)));
        self::assertNull($signer->resolve($edited."&\0".substr($token, 1)));
        self::assertNull($signer->resolve($edited.'&'.$token));
        self::assertNull($signer->resolve($token.'&'));
    }
}
