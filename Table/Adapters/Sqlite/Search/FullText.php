<?php
namespace CoreUI\Table\Adapters\Sqlite\Search;
use CoreUI\Table\Adapters\Mysql\Search\FullText as MysqlFullText;

/**
 * Полнотекстовый фильтр SQLite (LIKE-совместимый вариант).
 */
class FullText extends MysqlFullText {


    /**
     * Формирование условия поиска через LIKE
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

                $where = "{$search_field} LIKE {$quoted_value}";
            }
        }

        return $where;
    }
}
