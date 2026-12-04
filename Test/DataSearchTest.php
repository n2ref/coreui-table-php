<?php
namespace CoreUI\Test;

use CoreUI\Table\Adapters\Data\Search\Date;
use CoreUI\Table\Adapters\Data\Search\DateMonth;
use CoreUI\Table\Adapters\Data\Search\DateRange;
use CoreUI\Table\Adapters\Data\Search\Datetime;
use CoreUI\Table\Adapters\Data\Search\Equal;
use CoreUI\Table\Adapters\Data\Search\FullText;
use CoreUI\Table\Adapters\Data\Search\Greater;
use CoreUI\Table\Adapters\Data\Search\GreaterOrEqual;
use CoreUI\Table\Adapters\Data\Search\In;
use CoreUI\Table\Adapters\Data\Search\IsNull;
use CoreUI\Table\Adapters\Data\Search\Less;
use CoreUI\Table\Adapters\Data\Search\LessOrEqual;
use CoreUI\Table\Adapters\Data\Search\NotEqual;
use CoreUI\Table\Adapters\Data\Search\NotIn;
use CoreUI\Table\Adapters\Data\Search\Number;
use CoreUI\Table\Adapters\Data\Search\Text;
use PHPUnit\Framework\TestCase;

final class DataSearchTest extends TestCase {

    public function testTextSearch(): void {

        $search = (new Text())->setValue('li');

        self::assertTrue($search->isSearchData('Charlie'));
        self::assertFalse($search->isSearchData('Alpha'));
    }


    public function testTextSearchIgnoresEmptyValue(): void {

        self::assertFalse((new Text())->setValue('  ')->isSearchData('Charlie'));
    }


    public function testNumberBetween(): void {

        $search = (new Number())->setValue(['start' => 2, 'end' => 4]);

        self::assertTrue($search->isSearchData(2));
        self::assertTrue($search->isSearchData(4));
        self::assertFalse($search->isSearchData(1));
        self::assertFalse($search->isSearchData(5));
    }


    public function testNumberOnlyStart(): void {

        $search = (new Number())->setValue(['start' => 3, 'end' => null]);

        self::assertTrue($search->isSearchData(3));
        self::assertFalse($search->isSearchData(2));
    }


    public function testInSearch(): void {

        $search = (new In())->setValue(['a', 'c']);

        self::assertTrue($search->isSearchData('a'));
        self::assertFalse($search->isSearchData('b'));
    }


    public function testInSearchEmptyValueMatchesEverything(): void {

        $search = (new In())->setValue(['a', '']);

        self::assertTrue($search->isSearchData('b'));
    }


    public function testEqualSearch(): void {

        $search = (new Equal())->setValue(1);

        self::assertTrue($search->isSearchData('1'));
        self::assertFalse($search->isSearchData('2'));
    }


    public function testDateBetween(): void {

        $search = (new Date())->setValue(['start' => '2024-02-01', 'end' => '2024-03-31']);

        self::assertTrue($search->isSearchData('2024-02-15 10:00:00'));
        self::assertTrue($search->isSearchData('2024-03-31 23:00:00'));
        self::assertFalse($search->isSearchData('2024-04-01 00:00:00'));
    }


    public function testDatetimeBetween(): void {

        $search = (new Datetime())->setValue([
            'start' => '2024-02-01 00:00:00',
            'end'   => '2024-02-28 23:59:59',
        ]);

        self::assertTrue($search->isSearchData('2024-02-15 10:00:00'));
        self::assertFalse($search->isSearchData('2024-03-01 00:00:00'));
    }


    public function testDateMonth(): void {

        $search = (new DateMonth())->setValue('2024-06');

        self::assertTrue($search->isSearchData('2024-06-15 10:00:00'));
        self::assertFalse($search->isSearchData('2024-07-01 00:00:00'));
    }


    public function testNotEqual(): void {

        $search = (new NotEqual())->setValue('a');

        self::assertTrue($search->isSearchData('b'));
        self::assertFalse($search->isSearchData('a'));
    }


    public function testNotIn(): void {

        $search = (new NotIn())->setValue(['a', 'b']);

        self::assertTrue($search->isSearchData('c'));
        self::assertFalse($search->isSearchData('a'));
    }


    public function testIsNull(): void {

        $search = (new IsNull())->setValue(true);

        self::assertTrue($search->isSearchData(null));
        self::assertFalse($search->isSearchData('value'));

        $search->setValue(false);

        self::assertTrue($search->isSearchData('value'));
        self::assertFalse($search->isSearchData(null));
    }


    public function testComparisons(): void {

        self::assertTrue((new Greater())->setValue(5)->isSearchData(6));
        self::assertFalse((new Greater())->setValue(5)->isSearchData(5));

        self::assertTrue((new Less())->setValue(5)->isSearchData(4));
        self::assertFalse((new Less())->setValue(5)->isSearchData(5));

        self::assertTrue((new GreaterOrEqual())->setValue(5)->isSearchData(5));
        self::assertTrue((new LessOrEqual())->setValue(5)->isSearchData(5));
    }


    public function testDateRange(): void {

        $search = (new DateRange())->setValue([
            'start' => '2024-02-01',
            'end'   => '2024-03-31',
        ]);

        self::assertTrue($search->isSearchData('2024-02-15 10:00:00'));
        self::assertFalse($search->isSearchData('2024-04-01 00:00:00'));
    }


    public function testFullText(): void {

        $search = (new FullText())->setValue('char');

        self::assertTrue($search->isSearchData('Charlie'));
        self::assertFalse($search->isSearchData('Alpha'));
        self::assertFalse((new FullText())->setValue('  ')->isSearchData('Charlie'));
    }
}
