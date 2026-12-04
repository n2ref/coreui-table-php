<?php
namespace CoreUI\Table\Adapters\Clickhouse;


/**
 * Разбор SQL для ClickHouse.
 *
 * Синтаксис LIMIT/OFFSET и разбор частей запроса совпадает
 * с PostgreSQL-версией; отличаются только функции/операторы,
 * которые попадают в SQL через поля и фильтры приложения.
 */
class Select extends \CoreUI\Table\Adapters\Postgres\Select {
}
