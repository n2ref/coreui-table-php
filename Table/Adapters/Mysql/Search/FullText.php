<?php
namespace CoreUI\Table\Adapters\Mysql\Search;
use CoreUI\Table\Adapters\Mysql;

/**
 * Полнотекстовый фильтр MySQL.
 */
class FullText extends Mysql\Search {


    /**
     * Формирование условия MATCH ... AGAINST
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

                $where = "MATCH({$search_field}) AGAINST ({$quoted_value} IN BOOLEAN MODE)";
            }
        }

        return $where;
    }
}
