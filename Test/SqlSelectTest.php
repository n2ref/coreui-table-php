<?php
namespace CoreUI\Test;

use CoreUI\Table\Adapters\Clickhouse\Select as ClickhouseSelect;
use CoreUI\Table\Adapters\Mysql\Select as MysqlSelect;
use CoreUI\Table\Adapters\Postgres\Select as PostgresSelect;
use CoreUI\Table\Adapters\Sqlite\Select as SqliteSelect;
use CoreUI\Table\Clickhouse;
use CoreUI\Table\Sqlite;
use PHPUnit\Framework\TestCase;

final class SqlSelectTest extends TestCase {

    public function testMysqlSelectParsing(): void {

        $select = new MysqlSelect(
            'SELECT u.id, u.name AS user_name FROM users AS u WHERE u.active = 1 ORDER BY u.id DESC LIMIT 10'
        );

        self::assertSame('users', $select->getTable());
        self::assertSame('u', $select->getTableAlias());
        self::assertSame(['id' => 'u.id', 'user_name' => 'u.name'], $select->getSelectColumns());

        $select->addWhere('u.deleted = 0');
        $select->setOrderBy('u.name ASC');
        $select->setLimit(5, 10);

        $sql = $select->getSql();

        self::assertStringContainsString('u.active = 1 AND u.deleted = 0', $sql);
        self::assertStringContainsString('ORDER BY u.name ASC', $sql);
        self::assertStringContainsString('LIMIT 10, 5', $sql);
    }


    public function testMysqlCountSqlDropsOrderAndLimit(): void {

        $select = new MysqlSelect('SELECT id FROM users WHERE active = 1 ORDER BY id LIMIT 10');

        $select->setLimit(5, 10);

        $count_sql = $select->getCountSql();

        self::assertStringContainsString('COUNT(*)', $count_sql);
        self::assertStringNotContainsString('ORDER BY', $count_sql);
        self::assertStringNotContainsString('LIMIT', $count_sql);
    }


    public function testMysqlSqlPartsAreNotMutatedByGetter(): void {

        $select = new MysqlSelect('SELECT id FROM users WHERE active = 1 ORDER BY id LIMIT 10');

        $first  = $select->getSqlParts();
        $second = $select->getSqlParts();

        self::assertSame($first, $second);
    }


    public function testPostgresSelectParsing(): void {

        $select = new PostgresSelect(
            'SELECT u.id, u.name AS user_name FROM users AS u WHERE u.active = true ORDER BY u.id LIMIT 10'
        );

        self::assertSame('users', $select->getTable());
        self::assertSame('u', $select->getTableAlias());
        self::assertSame(['id' => 'u.id', 'user_name' => 'u.name'], $select->getSelectColumns());

        $select->addWhere('u.deleted = false');
        $select->setLimit(5, 10);

        $sql = $select->getSql();

        self::assertStringContainsString('u.active = true AND u.deleted = false', $sql);
        self::assertStringContainsString('LIMIT 5 OFFSET 10', $sql);
    }


    public function testPostgresCountSqlDropsOrderAndLimit(): void {

        $select = new PostgresSelect('SELECT id FROM users WHERE active = true ORDER BY id LIMIT 10 OFFSET 5');

        $count_sql = $select->getCountSql();

        self::assertStringContainsString('COUNT(*)', $count_sql);
        self::assertStringNotContainsString('ORDER BY', $count_sql);
        self::assertStringNotContainsString('LIMIT', $count_sql);
        self::assertStringNotContainsString('OFFSET', $count_sql);
    }


    public function testSqliteSelectUsesOffsetSyntax(): void {

        $select = new SqliteSelect('SELECT id FROM users WHERE active = 1 ORDER BY id LIMIT 10');

        $select->setLimit(5, 10);

        $sql = $select->getSql();

        self::assertStringContainsString('LIMIT 5 OFFSET 10', $sql);
        self::assertStringNotContainsString('LIMIT 10, 5', $sql);
        self::assertSame('users', $select->getTable());

        $count_sql = $select->getCountSql();

        self::assertStringContainsString('COUNT(*)', $count_sql);
        self::assertStringNotContainsString('LIMIT', $count_sql);
    }


    public function testSqliteSelectSupportsQuotedIdentifiers(): void {

        $select = new SqliteSelect('SELECT "u"."id" FROM "users" AS "u"');

        self::assertSame('users', $select->getTable());
        self::assertSame('u', $select->getTableAlias());
    }


    public function testClickhouseSelectUsesOffsetSyntax(): void {

        $select = new ClickhouseSelect('SELECT id FROM users ORDER BY id LIMIT 10');

        $select->setLimit(5, 10);

        $sql = $select->getSql();

        self::assertStringContainsString('LIMIT 5 OFFSET 10', $sql);
        self::assertSame('users', $select->getTable());

        $count_sql = $select->getCountSql();

        self::assertStringContainsString('COUNT(*)', $count_sql);
        self::assertStringNotContainsString('LIMIT', $count_sql);
    }


    public function testClickhouseSelectSupportsBacktickIdentifiers(): void {

        $select = new ClickhouseSelect('SELECT `u`.`id` FROM `users` AS `u`');

        self::assertSame('users', $select->getTable());
        self::assertSame('u', $select->getTableAlias());
    }


    public function testNewFacadesAreAvailable(): void {

        self::assertInstanceOf(\CoreUI\Table\Abstract\PDO::class, new Sqlite());
        self::assertInstanceOf(\CoreUI\Table\Abstract\PDO::class, new Clickhouse());
    }
}
