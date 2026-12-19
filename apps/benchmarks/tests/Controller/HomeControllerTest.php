<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Tests\Controller;

use App\Kernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class HomeControllerTest extends TestCase
{
    public function testItRendersTheHomePage(): void
    {
        $kernel = new Kernel('test', true);
        $request = Request::create('/');

        $response = $kernel->handle($request);

        self::assertSame(200, $response->getStatusCode());
        self::assertStringContainsString('href="/icons/grid"', (string) $response->getContent());
    }
}
