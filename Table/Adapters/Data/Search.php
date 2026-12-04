<?php
namespace CoreUI\Table\Adapters\Data;


/**
 * Базовый фильтр для массива данных.
 */
abstract class Search extends \CoreUI\Table\Abstract\Search {


    /**
     * Поиск
     * @param mixed $data_value
     * @return bool
     */
    abstract public function isSearchData(mixed $data_value): bool;
}
