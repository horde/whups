<?php

declare(strict_types=1);

namespace Horde\Whups\Test\Unit;

use Horde_Vfs_Base;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Whups;
use Whups_Ticket;

#[CoversClass(Whups_Ticket::class)]
class TicketMessageTest extends TestCase
{
    public function testMessageIdIsAnIntegerButItsFilenameIsAString(): void
    {
        $dir = Whups::VFS_MESSAGE_PATH . '/42';
        $vfs = $this->createMock(Horde_Vfs_Base::class);
        $vfs->method('exists')->willReturnMap([
            [$dir, 'id', false],
            [$dir, '1', true],
        ]);
        $vfs->expects($this->exactly(2))->method('writeData')
            ->with($dir, $this->isString());
        $vfs->expects($this->once())->method('deleteFile')
            ->with($dir, $this->identicalTo('1'));

        $ticket = new class ($vfs) extends Whups_Ticket {
            public function __construct(private Horde_Vfs_Base $vfs)
            {
                parent::__construct(42, []);
            }

            protected function _getVfs(): Horde_Vfs_Base
            {
                return $this->vfs;
            }
        };

        $id = $ticket->addMessage('Test message');
        $this->assertSame(1, $id);
        $ticket->deleteMessage($id);
    }
}
