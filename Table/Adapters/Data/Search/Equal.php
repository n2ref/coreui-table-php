<?php
namespace CoreUI\Table\Adapters\Data\Search;

/**
 *
 */
class Equal extends \CoreUI\Table\Adapters\Data\Search {


    /**
     * Поиск
     * @param mixed $data_value
     * @return bool
     */
    public function isSearchData(mixed $data_value): bool {

        $result       = false;
        $search_value = $this->getValue();

        if ($search_value == $data_value) {
            $result = true;
        }

        return $result;
    }
}