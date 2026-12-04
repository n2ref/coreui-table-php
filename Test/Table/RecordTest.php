<?php
namespace CoreUI\Test\Table;

use CoreUI\Table\Record;
use PHPUnit\Framework\TestCase;

final class RecordTest extends TestCase {

    public function testGetSetCell(): void {

        $record = new Record(['id' => 1, 'name' => 'Admin']);

        self::assertSame(1, $record->id);

        $record->name = 'Root';
        self::assertSame('Root', $record->name);

        $record->cell('name')->setValue('Admin');

        self::assertSame('Admin', $record->name);
        self::assertTrue(isset($record->name));

        unset($record->name);
        self::assertFalse(isset($record->name));
    }


    public function testMissingFieldDoesNotMutateRecord(): void {

        $record = new Record(['id' => 1]);

        self::assertSame('', $record->missing);
        self::assertFalse(isset($record->missing));

        self::assertSame('', $record->cell('missing')->getValue());
        self::assertTrue(isset($record->missing));
    }


    public function testIterationReturnsCellValues(): void {

        $record = new Record(['id' => 1, 'name' => 'Admin']);
        $values = [];

        foreach ($record as $field => $value) {
            $values[$field] = $value;
        }

        self::assertSame(['id' => 1, 'name' => 'Admin'], $values);
    }


    public function testLimitFields(): void {

        $record = new Record(['id' => 1, 'name' => 'Admin', 'role' => 'root']);

        $record->limitFields(['id', 'name']);

        self::assertSame(['id' => 1, 'name' => 'Admin'], $record->toArray());
        self::assertFalse(isset($record->role));
    }


    public function testToArrayWithMeta(): void {

        $record = new Record(['id' => 1, 'name' => 'Admin']);

        $record->cell('name')
            ->setAttr('class', 'fw-bold')
            ->setShow(false);

        $record->setAttr('class', 'table-warning');

        $result = $record->toArray();

        self::assertSame(1, $result['id']);
        self::assertSame('Admin', $result['name']);
        self::assertSame(['class' => 'fw-bold'], $result['_meta']['fields']['name']['attr']);
        self::assertFalse($result['_meta']['fields']['name']['show']);
        self::assertSame(['class' => 'table-warning'], $result['_meta']['attr']);
    }


    public function testAttributeClassesAreUnique(): void {

        $record = new Record([]);

        $record->addAttrClass('x');
        $record->addAttrClass('x');
        $record->addAttrClass('y z');

        self::assertSame('x y z', $record->getAttr('class'));

        $record->removeAttrClass('y');

        self::assertSame('x z', $record->getAttr('class'));
    }


    public function testAttributesKeepScalarAndArrayValues(): void {

        $record = new Record([]);

        $record->setAttributes([
            'disabled'  => true,
            'tabindex'  => 0,
            'data-list' => ['a', 'b'],
            'nullable'  => null,
            'ignored'   => new \stdClass(),
        ]);

        self::assertTrue($record->getAttr('disabled'));
        self::assertSame(0, $record->getAttr('tabindex'));
        self::assertSame(['a', 'b'], $record->getAttr('data-list'));
        self::assertNull($record->getAttr('nullable'));
        self::assertNull($record->getAttr('ignored'));
    }
}
