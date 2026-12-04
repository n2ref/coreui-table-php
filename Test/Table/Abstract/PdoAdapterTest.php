<?php
namespace CoreUI\Test\Table\Abstract;

use CoreUI\Table\Abstract\PDO as PdoAdapter;
use CoreUI\Table\Abstract\Search;
use CoreUI\Table\Exception;
use PHPUnit\Framework\TestCase;

final class FakeSearch extends Search {

    public function getWhere(): ?string {
        return is_null($this->getValue()) ? null : 'field = 1';
    }
}

final class PdoAdapterTest extends TestCase {

    private function adapter(): PdoAdapter {

        return new class extends PdoAdapter {

            public array $selects    = [];
            public array $allQueries = [];
            public array $oneQueries = [];
            public array $allResult  = [];
            public int   $estimate   = 0;


            protected function createSelect(string $query): object {

                $select = new class($query) {
                    public string  $query;
                    public array   $wheres = [];
                    public ?string $order  = null;
                    public ?string $limit  = null;

                    public function __construct(string $query) {
                        $this->query = $query;
                    }

                    public function addWhere(string|array $where): void {
                        $this->wheres = array_merge($this->wheres, (array)$where);
                    }

                    public function setOrderBy(string $order_by): void {
                        $this->order = $order_by;
                    }

                    public function setLimit(int $limit, ?int $offset = null): void {
                        $this->limit = $limit . ':' . ($offset ?? 0);
                    }

                    public function getSql(): string {
                        return 'MAIN ' . $this->query;
                    }

                    public function getCountSql(): string {
                        return 'COUNT ' . $this->query;
                    }
                };

                $this->selects[] = $select;

                return $select;
            }


            protected function getSearchClass(): string {
                return FakeSearch::class;
            }


            protected function estimateTotal(object $select): int {
                return $this->estimate;
            }


            protected function fetchAll(string $query, ?array $params = null): array {
                $this->allQueries[] = $query;

                return $this->allResult;
            }


            protected function fetchOne(string $query, ?array $params = null): ?string {
                $this->oneQueries[] = $query;

                return '42';
            }


            public function runFetch(): array {
                return $this->fetchData();
            }
        };
    }


    public function testFetchDataWithExactTotal(): void {

        $adapter = $this->adapter();

        $adapter->setQuery('SELECT * FROM users');
        $adapter->setPage(2, 10);
        $adapter->allResult = array_fill(0, 3, ['id' => 1]);

        $records = $adapter->runFetch();

        self::assertCount(3, $records);
        self::assertSame(42, $adapter->getTotalCount());
        self::assertSame('10:10', $adapter->selects[0]->limit);
        self::assertStringContainsString('COUNT', $adapter->oneQueries[0]);
        self::assertStringContainsString('MAIN', $adapter->allQueries[0]);
    }


    public function testFetchDataWithEstimatedTotal(): void {

        $adapter = $this->adapter();

        $adapter->setQuery('SELECT * FROM users');
        $adapter->setPage(2, 10);
        $adapter->setCalcTotal(PdoAdapter::CALC_ROUND);
        $adapter->estimate  = 100;
        $adapter->allResult = array_fill(0, 11, ['id' => 1]);

        $records = $adapter->runFetch();

        self::assertCount(10, $records);
        self::assertSame(20, $adapter->getTotalCount());
        self::assertSame('11:10', $adapter->selects[0]->limit);
        self::assertSame([], $adapter->oneQueries);
    }


    public function testSearchFiltersAreClonedAndSortIsValidated(): void {

        $adapter = $this->adapter();
        $search  = new FakeSearch();

        $adapter->setQuery('SELECT * FROM users');
        $adapter->setSearch(['field' => 'x'], ['field' => $search]);
        $adapter->setSort([
            ['field' => 'name', 'order' => 'DESC'],
            ['field' => 'bad', 'order' => 'unknown'],
        ], ['name' => 't.name']);
        $adapter->allResult = [['id' => 1]];

        $adapter->runFetch();

        self::assertNull($search->getValue());
        self::assertSame(['field = 1'], $adapter->selects[0]->wheres);
        self::assertSame('t.name DESC', $adapter->selects[0]->order);
    }


    public function testInvalidCalcTotalIsRejected(): void {

        $this->expectException(Exception::class);

        $this->adapter()->setCalcTotal('invalid');
    }
}
