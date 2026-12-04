<?php
namespace CoreUI\Table\Adapters\Data\Search;

/**
 * Фильтр NULL-значений.
 */
class IsNull extends \CoreUI\Table\Adapters\Data\Search {


    /**
     * Поиск
     * @param mixed $data_value
     * @return bool
     */
    public function isSearchData(mixed $data_value): bool {

        $search_value = $this->getValue();

        if (is_null($search_value)) {
            return false;
        }

        $is_null = filter_var($search_value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if (is_null($is_null)) {
            $is_null = true;
        }

        return is_null($data_value) === $is_null;
    }
}
