<?php
namespace CoreUI\Table\Adapters\Sqlite;


/**
 * Разбор SQL для SQLite.
 *
 * SQLite использует тот же синтаксис LIMIT/OFFSET, что и MySQL,
 * но предпочтителен явный вариант `LIMIT n OFFSET m`.
 */
class Select extends \CoreUI\Table\Adapters\Mysql\Select {


    /**
     * Установка LIMIT и OFFSET для SQLite.
     * @param int      $limit
     * @param int|null $offset
     * @return void
     */
    public function setLimit(int $limit, ?int $offset = null): void {

        $this->sql['LIMIT'] = is_null($offset)
            ? (string)$limit
            : "{$limit} OFFSET {$offset}";
    }
}
