<?php
namespace CoreUI\Table\Adapters\Postgres\Search;
use CoreUI\Table\Adapters\Postgres;

/**
 *
 */
class Custom extends Postgres\Search {


    /**
     * Формирование условия для поиска
     * @return string|null
     */
    public function getWhere():? string {

        $where = null;

        $search_value = $this->getValue();
        $search_field = $this->getField();

        if (is_string($search_field)) {
            $search_field = trim($search_field);

            if (is_string($search_value) || is_numeric($search_value)) {
                if ($search_value != '') {
                    $where = strtr($search_field, [
                        '%?%' => $this->connection->quote("%{$search_value}%"),
                        '%?'  => $this->connection->quote("%{$search_value}"),
                        '?%'  => $this->connection->quote("{$search_value}%"),
                        '?'   => $this->connection->quote($search_value),
                    ]);
                }

            } elseif (is_array($search_value)) {
                $replace    = [];
                $positional = [];

                foreach ($search_value as $key => $value) {
                    if ( ! is_string($value) && ! is_numeric($value)) {
                        continue;
                    }

                    $quoted = $this->connection->quote($value);

                    if (is_string($key)) {
                        $replace[":{$key}"] = $quoted;

                    } else {
                        $positional[] = $quoted;
                    }
                }

                $search_field = strtr($search_field, $replace);

                foreach ($positional as $quoted) {
                    $search_field = preg_replace_callback('~\?~', static function() use($quoted) {
                        return $quoted;
                    }, $search_field, 1);
                }

                $where = $search_field;
            }
        }

        return $where;
    }
}
