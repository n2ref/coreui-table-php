<?php
namespace CoreUI\Table\Adapters\Data\Search;

/**
 * Фильтр «больше или равно».
 */
class GreaterOrEqual extends \CoreUI\Table\Adapters\Data\Search {


    /**
     * Поиск
     * @param mixed $data_value
     * @return bool
     */
    public function isSearchData(mixed $data_value): bool {

        $search_value = $this->getValue();

        if (is_null($search_value) || ! is_scalar($data_value)) {
            return false;
        }

        return $data_value >= $search_value;
    }
}
