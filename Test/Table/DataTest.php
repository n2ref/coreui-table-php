<?php
namespace CoreUI\Test\Table;

use CoreUI\Table\Adapters\Data\Search\In;
use CoreUI\Table\Adapters\Data\Search\Number;
use CoreUI\Table\Adapters\Data\Search\Text;
use CoreUI\Table\Data;
use CoreUI\Table\Exception;
use PHPUnit\Framework\TestCase;

final class DataTest extends TestCase {

    private function rows(): array {

        return [
            ['id' => 1, 'name' => 'Alpha',   'group' => 'a', 'score' => 1, 'date' => '2024-01-15 10:00:00'],
            ['id' => 2, 'name' => 'Bravo',   'group' => 'b', 'score' => 2, 'date' => '2024-02-15 10:00:00'],
            ['id' => 3, 'name' => 'Charlie', 'group' => 'a', 'score' => 3, 'date' => '2024-03-15 10:00:00'],
            ['id' => 4, 'name' => 'Delta',   'group' => 'c', 'score' => 4, 'date' => '2024-04-15 10:00:00'],
            ['id' => 5, 'name' => 'Echo',    'group' => 'b', 'score' => 5, 'date' => '2024-05-15 10:00:00'],
        ];
    }


    private function table(): Data {

        return (new Data())->setData($this->rows());
    }


    public function testPagination(): void {

        $records = $this->table()
            ->setPage(2, 2)
            ->fetchRecords();

        self::assertCount(2, $records);
        self::assertSame(3, $records[0]->id);
        self::assertSame(4, $records[1]->id);
    }


    public function testZeroPageCountReturnsAllRows(): void {

        $records = $this->table()
            ->setPage(1, 0)
            ->fetchRecords();

        self::assertCount(5, $records);
    }


    public function testOutOfRangePageReturnsEmptyList(): void {

        $table   = $this->table()->setPage(10, 2);
        $records = $table->fetchRecords();

        self::assertSame([], $records);
        self::assertSame(5, $table->getResult()['total']);
    }


    public function testSorting(): void {

        $records = $this->table()
            ->setPage(1, 2)
            ->setSort([['field' => 'score', 'order' => 'DESC']], ['score'])
            ->fetchRecords();

        self::assertSame(5, $records[0]->id);
        self::assertSame(4, $records[1]->id);
    }


    public function testInvalidSortIsIgnored(): void {

        $records = $this->table()
            ->setPage(1, 5)
            ->setSort([['field' => 'unknown', 'order' => 'ASC']], ['name'])
            ->fetchRecords();

        self::assertSame(1, $records[0]->id);
    }


    public function testTextSearch(): void {

        $table = $this->table()->setSearch(['name' => 'li'], ['name' => new Text()]);

        $records = $table->fetchRecords();

        self::assertCount(1, $records);
        self::assertSame('Charlie', $records[0]->name);
        self::assertSame(1, $table->getResult()['total']);
    }


    public function testNumberBetweenSearch(): void {

        $records = $this->table()
            ->setSearch(['score' => ['start' => 2, 'end' => 3]], ['score' => new Number()])
            ->fetchRecords();

        self::assertCount(2, $records);
        self::assertSame(2, $records[0]->id);
        self::assertSame(3, $records[1]->id);
    }


    public function testInSearch(): void {

        $records = $this->table()
            ->setSearch(['group' => ['a', 'c']], ['group' => new In()])
            ->fetchRecords();

        self::assertCount(3, $records);
    }


    public function testSetDataResetsFetchedState(): void {

        $table = $this->table();

        self::assertCount(5, $table->fetchRecords());

        $table->setData([['id' => 10, 'name' => 'New']]);

        $records = $table->fetchRecords();

        self::assertCount(1, $records);
        self::assertSame(10, $records[0]->id);
        self::assertSame(1, $table->getResult()['total']);
    }


    public function testInvalidPageIsRejected(): void {

        $this->expectException(Exception::class);

        $this->table()->setPage(0);
    }
}
