<?php
namespace CoreUI\Table\Adapters\Mysql;


/**
 * Базовый фильтр MySQL.
 */
abstract class Search extends \CoreUI\Table\Abstract\Search {


    /**
     * Формирование условия для поиска
     * @return string|null
     */
    abstract public function getWhere():? string;
}
