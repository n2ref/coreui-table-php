<?php
namespace CoreUI\Table\Adapters\Postgres\Search;
use CoreUI\Table\Adapters\Postgres;

/**
 * Полнотекстовый фильтр PostgreSQL.
 */
class FullText extends Postgres\Search {


    /**
     * Формирование условия полнотекстового поиска
     * @return string|null
     */
    public function getWhere():? string {

        $where = null;

        $search_value = $this->getValue();
        $search_field = $this->getField();

        if (is_string($search_value) && is_string($search_field)) {
            $search_value = trim($search_value);
            $search_field = trim($search_field);

            if ($search_value !== '' && $search_field !== '') {
                $quoted_value = $this->connection->quote($search_value);

                $where = "to_tsvector({$search_field}) @@ plainto_tsquery({$quoted_value})";
            }
        }

        return $where;
    }
}
