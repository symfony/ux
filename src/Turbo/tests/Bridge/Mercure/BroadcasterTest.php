<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Turbo\Tests\Bridge\Mercure;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mercure\Jwt\StaticTokenProvider;
use Symfony\Component\Mercure\MockHub;
use Symfony\Component\Mercure\Update;
use Symfony\UX\Turbo\Bridge\Mercure\Broadcaster;
use Symfony\UX\Turbo\Bridge\Mercure\TopicResolver;
use Symfony\UX\Turbo\Broadcaster\IdAccessor;

final class BroadcasterTest extends TestCase
{
    /**
     * @param list<string> $id
     */
    #[DataProvider('provideIdentifiers')]
    public function testTopicOfAnEntity(array $id, string $expectedTopic): void
    {
        $entity = new \stdClass();
        $entity->id = $id;
        $topicResolver = new TopicResolver(new IdAccessor());

        $this->assertSame($expectedTopic, $this->getBroadcastTopic($id));
        $this->assertSame([$expectedTopic], $topicResolver->resolveForProtocolV0([$entity]));
        $this->assertSame([$expectedTopic], $topicResolver->resolveForProtocolV1([$entity]));
    }

    /**
     * @return iterable<string, array{list<string>, string}>
     */
    public static function provideIdentifiers(): iterable
    {
        yield 'single value' => [['a-b'], 'https://symfony.com/ux-turbo/stdClass/a-b'];
        yield 'numbers' => [['12', '34'], 'https://symfony.com/ux-turbo/stdClass/12-34'];
        yield 'dash in the second value' => [['acme', 'q3-plan'], 'https://symfony.com/ux-turbo/stdClass/acme-q3%2Dplan'];
        yield 'dash in the first value' => [['acme-q3', 'plan'], 'https://symfony.com/ux-turbo/stdClass/acme%2Dq3-plan'];
        yield 'reserved characters' => [['a/b', 'c d'], 'https://symfony.com/ux-turbo/stdClass/a%2Fb-c%20d'];
    }

    /**
     * @param list<string> $id
     */
    private function getBroadcastTopic(array $id): string
    {
        $topics = [];
        $hub = new MockHub('http://127.0.0.1:3000/.well-known/mercure', new StaticTokenProvider('token'), static function (Update $update) use (&$topics): string {
            $topics = $update->getTopics();

            return 'id';
        });

        new Broadcaster('default', $hub)->broadcast(new \stdClass(), 'update', ['rendered_action' => '<turbo-stream></turbo-stream>', 'id' => $id, 'private' => true]);

        $this->assertCount(1, $topics);

        return $topics[0];
    }
}
