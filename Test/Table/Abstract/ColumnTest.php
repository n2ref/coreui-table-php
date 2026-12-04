<?php
namespace CoreUI\Test\Table\Abstract;

use CoreUI\Table\Abstract\Column;
use PHPUnit\Framework\TestCase;

final class ColumnTest extends TestCase {

    private function column(array $data = []): Column {

        return new class($data) extends Column {
            public function __construct(private array $data) {}
            public function toArray(): array { return $this->data; }
        };
    }


    public function testNullableGettersReturnNull(): void {

        $column = $this->column();

        self::assertNull($column->getLabel());
        self::assertNull($column->getDescription());
        self::assertNull($column->getField());
    }


    public function testHeaderClassesAreUnique(): void {

        $column = $this->column();

        $column->addAttrHeaderClass('a');
        $column->addAttrHeaderClass('a');
        $column->addAttrHeaderClass('b c');

        self::assertSame('a b c', $column->getAttrHeader('class'));

        $column->removeAttrHeaderClass('b');

        self::assertSame('a c', $column->getAttrHeader('class'));
    }


    public function testHeaderAttributesKeepScalarAndArrayValues(): void {

        $column = $this->column();

        $column->setAttributesHeader([
            'data-role' => ['a', 'b'],
            'colspan'   => 2,
            'hidden'    => true,
        ]);

        self::assertSame(['a', 'b'], $column->getAttrHeader('data-role'));
        self::assertSame(2, $column->getAttrHeader('colspan'));
        self::assertTrue($column->getAttrHeader('hidden'));
    }
}
