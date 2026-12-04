<?php
namespace CoreUI\Test;

use CoreUI\Table\Adapters\Clickhouse\Search\FullText as ClickhouseFullText;
use CoreUI\Table\Adapters\Mysql\Search\DateRange as MysqlDateRange;
use CoreUI\Table\Adapters\Mysql\Search\FullText as MysqlFullText;
use CoreUI\Table\Adapters\Mysql\Search\Greater as MysqlGreater;
use CoreUI\Table\Adapters\Mysql\Search\GreaterOrEqual as MysqlGreaterOrEqual;
use CoreUI\Table\Adapters\Mysql\Search\IsNull as MysqlIsNull;
use CoreUI\Table\Adapters\Mysql\Search\Less as MysqlLess;
use CoreUI\Table\Adapters\Mysql\Search\LessOrEqual as MysqlLessOrEqual;
use CoreUI\Table\Adapters\Mysql\Search\NotEqual as MysqlNotEqual;
use CoreUI\Table\Adapters\Mysql\Search\NotIn as MysqlNotIn;
use CoreUI\Table\Adapters\Postgres\Search\FullText as PostgresFullText;
use CoreUI\Table\Adapters\Sqlite\Search\FullText as SqliteFullText;
use PHPUnit\Framework\TestCase;

final class FakePdo extends \PDO {

    public function __construct() {
    }


    public function quote(string $string, int $type = \PDO::PARAM_STR): string|false {
        return "'" . str_replace("'", "''", $string) . "'";
    }
}

final class SqlSearchFiltersTest extends TestCase {

    private function pdo(): \PDO {

        return new FakePdo();
    }


    public function testMysqlFilters(): void {

        $pdo = $this->pdo();

        $not_equal = (new MysqlNotEqual())->setConnection($pdo)->setField('email')->setValue("a'b");
        self::assertSame("email <> 'a''b'", $not_equal->getWhere());

        $not_in = (new MysqlNotIn())->setConnection($pdo)->setField('role')->setValue(['a', 'b']);
        self::assertSame("role NOT IN ('a','b')", $not_in->getWhere());

        $is_null = (new MysqlIsNull())->setConnection($pdo)->setField('deleted_at')->setValue(true);
        self::assertSame('deleted_at IS NULL', $is_null->getWhere());

        $is_null->setValue(false);
        self::assertSame('deleted_at IS NOT NULL', $is_null->getWhere());

        self::assertSame("score > '5'", (new MysqlGreater())->setConnection($pdo)->setField('score')->setValue(5)->getWhere());
        self::assertSame("score < '5'", (new MysqlLess())->setConnection($pdo)->setField('score')->setValue(5)->getWhere());
        self::assertSame("score >= '5'", (new MysqlGreaterOrEqual())->setConnection($pdo)->setField('score')->setValue(5)->getWhere());
        self::assertSame("score <= '5'", (new MysqlLessOrEqual())->setConnection($pdo)->setField('score')->setValue(5)->getWhere());

        $date_range = (new MysqlDateRange())->setConnection($pdo)->setField('created_at');
        $date_range->setValue(['start' => '2024-01-01', 'end' => '2024-02-01']);

        self::assertSame("created_at BETWEEN '2024-01-01' AND '2024-02-01'", $date_range->getWhere());

        $full_text = (new MysqlFullText())->setConnection($pdo)->setField('title')->setValue('word');
        self::assertSame("MATCH(title) AGAINST ('word' IN BOOLEAN MODE)", $full_text->getWhere());
    }


    public function testPostgresFullText(): void {

        $full_text = (new PostgresFullText())->setConnection($this->pdo())->setField('title')->setValue('word');

        self::assertSame("to_tsvector(title) @@ plainto_tsquery('word')", $full_text->getWhere());
    }


    public function testSqliteFullText(): void {

        $full_text = (new SqliteFullText())->setConnection($this->pdo())->setField('title')->setValue('word');

        self::assertSame("title LIKE '%word%'", $full_text->getWhere());
    }


    public function testClickhouseFullText(): void {

        $full_text = (new ClickhouseFullText())->setConnection($this->pdo())->setField('title')->setValue('word');

        self::assertSame("title ILIKE '%word%'", $full_text->getWhere());
    }
}
