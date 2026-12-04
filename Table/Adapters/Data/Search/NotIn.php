<?php
namespace CoreUI\Table\Adapters\Data\Search;

/**
 * Фильтр «не входит в список».
 */
class NotIn extends \CoreUI\Table\Adapters\Data\Search {


    /**
     * Поиск
     * @param mixed $data_value
     * @return bool
     */
    public function isSearchData(mixed $data_value): bool {

        $search_value = $this->getValue();

        if ( ! is_array($search_value) || ! $search_value) {
            return false;
        }

        if (in_array('', $search_value)) {
            return false;
        }

        return ! in_array($data_value, $search_value);
    }
}
