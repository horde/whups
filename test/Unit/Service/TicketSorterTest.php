<?php

declare(strict_types=1);

namespace Horde\Whups\Test\Unit\Service;

use Horde\Core\Service\PrefsService;
use Horde\Whups\Service\TicketSorter;
use Horde_Registry;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(TicketSorter::class)]
final class TicketSorterTest extends TestCase
{
    /** @return iterable<string, array{int, list<int>, list<int>}> */
    public static function numericDirections(): iterable
    {
        yield 'ascending' => [0, [3, 2, 1], [1, 2, 3]];
        yield 'descending' => [1, [1, 2, 3], [3, 2, 1]];
    }

    /**
     * @param list<int> $input
     * @param list<int> $expected
     */
    #[DataProvider('numericDirections')]
    public function testSortsNumericTicketIds(int $direction, array $input, array $expected): void
    {
        $registry = $this->createMock(Horde_Registry::class);
        $registry->method('getAuth')->willReturn('test-user');
        $sorter = new TicketSorter($this->createStub(PrefsService::class), $registry);
        $tickets = array_map(static fn (int $id): array => ['id' => $id], $input);

        $sorter->sort($tickets, 'id', $direction);

        self::assertSame($expected, array_column($tickets, 'id'));
    }
}
