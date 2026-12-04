<?php
namespace CoreUI\Test\Table;

use CoreUI\Table\Cell;
use PHPUnit\Framework\TestCase;

final class CellTest extends TestCase {

    public function testStringConversion(): void {

        self::assertSame('42', (string)new Cell(42));
        self::assertSame('', (string)new Cell(null));
        self::assertSame('["a","b"]', (string)new Cell(['a', 'b']));
    }


    public function testValueAndVisibility(): void {

        $cell = new Cell('admin');

        self::assertSame('admin', $cell->getValue());

        $cell->setValue('root');
        $cell->setShow(false);

        self::assertSame('root', $cell->getValue());
        self::assertFalse($cell->getShow());
    }


    public function testToArray(): void {

        $cell = new Cell('admin');

        self::assertSame(['value' => 'admin'], $cell->toArray());

        $cell->setAttr('class', 'fw-bold');
        $cell->setShow(true);

        self::assertSame([
            'value' => 'admin',
            'show'  => true,
            'attr'  => ['class' => 'fw-bold'],
        ], $cell->toArray());
    }
}
