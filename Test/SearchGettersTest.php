<?php
namespace CoreUI\Test;

use CoreUI\Table\Adapters\Data\Search\Date;
use CoreUI\Table\Adapters\Data\Search\DateMonth;
use CoreUI\Table\Adapters\Data\Search\Datetime;
use CoreUI\Table\Adapters\Data\Search\Equal as DataEqual;
use CoreUI\Table\Adapters\Data\Search\In as DataIn;
use CoreUI\Table\Adapters\Data\Search\Number;
use CoreUI\Table\Adapters\Data\Search\Text;
use CoreUI\Table\Adapters\Mysql\Search\Between as MysqlBetween;
use CoreUI\Table\Adapters\Mysql\Search\Custom as MysqlCustom;
use CoreUI\Table\Adapters\Mysql\Search\Equal as MysqlEqual;
use CoreUI\Table\Adapters\Mysql\Search\In as MysqlIn;
use CoreUI\Table\Adapters\Mysql\Search\Like as MysqlLike;
use CoreUI\Table\Adapters\Postgres\Search\Between as PostgresBetween;
use CoreUI\Table\Adapters\Postgres\Search\Custom as PostgresCustom;
use CoreUI\Table\Adapters\Postgres\Search\Equal as PostgresEqual;
use CoreUI\Table\Adapters\Postgres\Search\In as PostgresIn;
use CoreUI\Table\Adapters\Postgres\Search\Like as PostgresLike;
use CoreUI\Table\Clickhouse;
use CoreUI\Table\Data;
use CoreUI\Table\Mysql;
use CoreUI\Table\Postgres;
use CoreUI\Table\Sqlite;
use PHPUnit\Framework\TestCase;

final class SearchGettersTest extends TestCase {

    public function testMysqlSearchGetters(): void {

        $table = new Mysql();

        self::assertInstanceOf(MysqlLike::class, $table->getSearchLike());
        self::assertInstanceOf(MysqlEqual::class, $table->getSearchEqual());
        self::assertInstanceOf(MysqlIn::class, $table->getSearchIn());
        self::assertInstanceOf(MysqlBetween::class, $table->getSearchBetween());
        self::assertInstanceOf(MysqlCustom::class, $table->getSearchCustom());

        self::assertSame('u.email', $table->getSearchLike()->setField('u.email')->getField());
    }


    public function testPostgresSearchGetters(): void {

        $table = new Postgres();

        self::assertInstanceOf(PostgresLike::class, $table->getSearchLike());
        self::assertInstanceOf(PostgresEqual::class, $table->getSearchEqual());
        self::assertInstanceOf(PostgresIn::class, $table->getSearchIn());
        self::assertInstanceOf(PostgresBetween::class, $table->getSearchBetween());
        self::assertInstanceOf(PostgresCustom::class, $table->getSearchCustom());

        self::assertSame('u.email', $table->getSearchLike()->setField('u.email')->getField());
    }


    public function testSqliteUsesMysqlSearchGetters(): void {

        $table = new Sqlite();

        self::assertInstanceOf(MysqlLike::class, $table->getSearchLike());
        self::assertInstanceOf(MysqlEqual::class, $table->getSearchEqual());
        self::assertInstanceOf(MysqlIn::class, $table->getSearchIn());
        self::assertInstanceOf(MysqlBetween::class, $table->getSearchBetween());
        self::assertInstanceOf(MysqlCustom::class, $table->getSearchCustom());

        self::assertSame('email', $table->getSearchLike()->setField('email')->getField());
    }


    public function testClickhouseUsesPostgresSearchGetters(): void {

        $table = new Clickhouse();

        self::assertInstanceOf(PostgresLike::class, $table->getSearchLike());
        self::assertInstanceOf(PostgresEqual::class, $table->getSearchEqual());
        self::assertInstanceOf(PostgresIn::class, $table->getSearchIn());
        self::assertInstanceOf(PostgresBetween::class, $table->getSearchBetween());
        self::assertInstanceOf(PostgresCustom::class, $table->getSearchCustom());

        self::assertSame('login', $table->getSearchLike()->setField('login')->getField());
    }


    public function testDataSearchGetters(): void {

        $table = new Data();

        self::assertInstanceOf(Text::class, $table->getSearchText());
        self::assertInstanceOf(Number::class, $table->getSearchNumber());
        self::assertInstanceOf(Date::class, $table->getSearchDate());
        self::assertInstanceOf(Datetime::class, $table->getSearchDatetime());
        self::assertInstanceOf(DateMonth::class, $table->getSearchDateMonth());
        self::assertInstanceOf(DataEqual::class, $table->getSearchEqual());
        self::assertInstanceOf(DataIn::class, $table->getSearchIn());

        self::assertSame('email', $table->getSearchText()->setField('email')->getField());
    }


    public function testMysqlAdditionalSearchGetters(): void {

        $table = new Mysql();

        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\NotEqual::class, $table->getSearchNotEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\NotIn::class, $table->getSearchNotIn());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\IsNull::class, $table->getSearchIsNull());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\Greater::class, $table->getSearchGreater());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\Less::class, $table->getSearchLess());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\GreaterOrEqual::class, $table->getSearchGreaterOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\LessOrEqual::class, $table->getSearchLessOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\DateRange::class, $table->getSearchDateRange());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\FullText::class, $table->getSearchFullText());
    }


    public function testPostgresAdditionalSearchGetters(): void {

        $table = new Postgres();

        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\NotEqual::class, $table->getSearchNotEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\NotIn::class, $table->getSearchNotIn());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\IsNull::class, $table->getSearchIsNull());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\Greater::class, $table->getSearchGreater());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\Less::class, $table->getSearchLess());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\GreaterOrEqual::class, $table->getSearchGreaterOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\LessOrEqual::class, $table->getSearchLessOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\DateRange::class, $table->getSearchDateRange());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\FullText::class, $table->getSearchFullText());
    }


    public function testSqliteAndClickhouseAdditionalSearchGetters(): void {

        $sqlite = new Sqlite();

        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\NotEqual::class, $sqlite->getSearchNotEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\NotIn::class, $sqlite->getSearchNotIn());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\IsNull::class, $sqlite->getSearchIsNull());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\Greater::class, $sqlite->getSearchGreater());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\Less::class, $sqlite->getSearchLess());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\GreaterOrEqual::class, $sqlite->getSearchGreaterOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\LessOrEqual::class, $sqlite->getSearchLessOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Mysql\Search\DateRange::class, $sqlite->getSearchDateRange());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Sqlite\Search\FullText::class, $sqlite->getSearchFullText());


        $clickhouse = new Clickhouse();

        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\NotEqual::class, $clickhouse->getSearchNotEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\NotIn::class, $clickhouse->getSearchNotIn());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\IsNull::class, $clickhouse->getSearchIsNull());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\Greater::class, $clickhouse->getSearchGreater());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\Less::class, $clickhouse->getSearchLess());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\GreaterOrEqual::class, $clickhouse->getSearchGreaterOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\LessOrEqual::class, $clickhouse->getSearchLessOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Postgres\Search\DateRange::class, $clickhouse->getSearchDateRange());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Clickhouse\Search\FullText::class, $clickhouse->getSearchFullText());
    }


    public function testDataAdditionalSearchGetters(): void {

        $table = new Data();

        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\NotEqual::class, $table->getSearchNotEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\NotIn::class, $table->getSearchNotIn());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\IsNull::class, $table->getSearchIsNull());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\Greater::class, $table->getSearchGreater());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\Less::class, $table->getSearchLess());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\GreaterOrEqual::class, $table->getSearchGreaterOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\LessOrEqual::class, $table->getSearchLessOrEqual());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\DateRange::class, $table->getSearchDateRange());
        self::assertInstanceOf(\CoreUI\Table\Adapters\Data\Search\FullText::class, $table->getSearchFullText());
    }
}
