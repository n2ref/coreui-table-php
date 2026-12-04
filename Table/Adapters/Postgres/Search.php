<?php
namespace CoreUI\Table\Adapters\Postgres;


/**
 * Базовый фильтр PostgreSQL.
 */
abstract class Search extends \CoreUI\Table\Abstract\Search {


    /**
     * Формирование условия для поиска
     * @return string|null
     */
    abstract public function getWhere():? string;
}
