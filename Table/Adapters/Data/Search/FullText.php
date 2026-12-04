<?php
namespace CoreUI\Table\Adapters\Data\Search;

/**
 * Полнотекстовый фильтр для массива данных.
 */
class FullText extends \CoreUI\Table\Adapters\Data\Search {


    /**
     * Поиск
     * @param mixed $data_value
     * @return bool
     */
    public function isSearchData(mixed $data_value): bool {

        $search_value = $this->getValue();

        if ( ! is_string($search_value) || trim($search_value) === '') {
            return false;
        }

        if ( ! is_scalar($data_value)) {
            return false;
        }

        return mb_stripos((string)$data_value, trim($search_value), 0, 'UTF-8') !== false;
    }
}
