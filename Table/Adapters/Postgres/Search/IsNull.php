<?php
namespace CoreUI\Table\Adapters\Postgres\Search;
use CoreUI\Table\Adapters\Postgres;

/**
 * Фильтр NULL-значений.
 */
class IsNull extends Postgres\Search {


    /**
     * Формирование условия IS NULL / IS NOT NULL
     * @return string|null
     */
    public function getWhere():? string {

        $where = null;

        $search_value = $this->getValue();
        $search_field = $this->getField();

        if ( ! is_null($search_value) && is_string($search_field)) {
            $search_field = trim($search_field);

            if ($search_field !== '') {
                $is_null = filter_var($search_value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

                if (is_null($is_null)) {
                    $is_null = true;
                }

                $where = $search_field . ($is_null ? ' IS NULL' : ' IS NOT NULL');
            }
        }

        return $where;
    }
}
