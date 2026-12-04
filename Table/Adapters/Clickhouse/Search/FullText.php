<?php
namespace CoreUI\Table\Adapters\Clickhouse\Search;
use CoreUI\Table\Adapters\Postgres\Search\FullText as PostgresFullText;

/**
 * Полнотекстовый фильтр ClickHouse.
 */
class FullText extends PostgresFullText {


    /**
     * Формирование условия поиска через ILIKE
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
                $quoted_value = $this->connection->quote("%{$search_value}%");

                $where = "{$search_field} ILIKE {$quoted_value}";
            }
        }

        return $where;
    }
}
