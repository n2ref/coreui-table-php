<?php
namespace CoreUI\Table\Adapters\Postgres\Search;
use CoreUI\Table\Adapters\Postgres;

/**
 *
 */
class Like extends Postgres\Search {


    /**
     * Формирование условия для поиска
     * @return string|null
     */
    public function getWhere():? string {

        $where = null;

        $search_value = $this->getValue();
        $search_field = $this->getField();

        if (is_string($search_value) && is_string($search_field)) {
            $search_value = trim($search_value);
            $search_field = trim($search_field);

            if ($search_value != '') {
                $quoted_value = $this->connection->quote("%{$search_value}%");

                // ILIKE для регистронезависимого поиска, как LIKE в MySQL
                $where = "{$search_field} ILIKE {$quoted_value}";
            }
        }

        return $where;
    }
}
