<?php

declare(strict_types=1);

namespace App\Stocking\Tests\Entity;

use App\Stocking\Entity\StockLevelEntity;
use PHPUnit\Framework\TestCase;

final class StockQuantityGateTest extends TestCase
{
    public function testNonPositiveQuantityMutationsAreRejectedWithoutChangingFacts(): void
    {
        $level = new StockLevelEntity('stock-1', 'location-1', onHand: 6, reserved: 2, incoming: 3);

        foreach ([
            'receive' => 0,
            'scheduleIncoming' => -2,
            'receiveIncoming' => 0,
            'reserve' => -1,
            'release' => 0,
            'consumeReserved' => -4,
        ] as $method => $quantity) {
            try {
                $level->{$method}($quantity);
                self::fail($method.' must reject a non-positive quantity.');
            } catch (\InvalidArgumentException $exception) {
                self::assertSame('Quantity must be greater than zero.', $exception->getMessage());
            }
        }

        self::assertSame(6, $level->onHand());
        self::assertSame(2, $level->reserved());
        self::assertSame(4, $level->available());
        self::assertSame(3, $level->incoming());
    }
}
