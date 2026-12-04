<?php
namespace CoreUI\Table\Adapters\Postgres;


/**
 *
 */
class Select {

    /**
     * @var array
     */
    protected array $sql = [];

    /**
     * @var array
     */
    protected array $sub_queries = [];


    /**
     * Создание разборщика PostgreSQL-запроса.
     * @param string $sql Текст SQL запроса
     */
    public function __construct(string $sql) {
        $this->parse($sql);
    }


    /**
     * Получение sql запроса разделенного на части
     * @return array
     */
    public function getSqlParts(): array {

        $sql = $this->sql;

        foreach ($sql as $key => $sql_part) {

            if (empty($sql_part)) {
                unset($sql[$key]);
                continue;
            }

            if ( ! empty($this->sub_queries)) {
                foreach ($this->sub_queries as $hash => $query) {
                    $sql[$key] = str_replace($hash, $query, $sql[$key]);
                }
            }
        }


        return $sql;
    }


    /**
     * Получение колонок
     * @return array
     */
    public function getSelectColumns(): array {

        $columns = [];

        if ( ! empty($this->sql['SELECT'])) {
            $select_explode = explode(',', $this->sql['SELECT']);

            if ( ! empty($select_explode)) {
                foreach ($select_explode as $select_column) {
                    if (preg_match('~\s*(.*)\s+AS\s+["`]?([\w\d_ ]+)["`]?\s*$~mi', trim($select_column), $matches)) {
                        $field = $matches[1];

                        if (preg_match('~^(\[\d*\])$~', $field, $matches_sub_query)) {
                            $field = $this->sub_queries[$matches_sub_query[1]] ?? $field;
                        }

                        $columns[$matches[2]] = $field;

                    } elseif (preg_match('~\s*["`]?([\w\d_ \.]+)["`]?\s*$~mi', trim($select_column), $matches)) {
                        $alias = $matches[1];

                        if (mb_strpos($alias, '.') !== false) {
                            $alias = mb_substr($alias, mb_strrpos($alias, '.') + 1);
                        }

                        $columns[$alias] = $matches[1];
                    }
                }
            }
        }

        return $columns;
    }


    /**
     * Добавление условия WHERE.
     * @param string|array $where
     * @return void
     */
    public function addWhere(string|array $where): void {

        $where = is_array($where) ? implode(' AND ', $where) : $where;

        if ( ! empty($this->sql['WHERE'])) {
            $this->sql['WHERE'] .= ' AND ' . $where;
        } else {
            $this->sql['WHERE'] = $where;
        }
    }


    /**
     * Установка сортировки.
     * @param string $order_by
     * @return void
     */
    public function setOrderBy(string $order_by): void {

        $this->sql['ORDER BY'] = $order_by;
    }


    /**
     * Установка LIMIT и OFFSET.
     * @param int      $limit
     * @param int|null $offset
     * @return void
     */
    public function setLimit(int $limit, ?int $offset = null): void {

        $this->sql['LIMIT'] = $limit . (is_int($offset) && $offset > 0 ? " OFFSET {$offset}" : '');
    }


    /**
     * Получение sql запроса для подсчета строк (без сортировки и лимита)
     * @return string
     */
    public function getCountSql(): string {

        $sql_parts = $this->getSqlParts();

        unset($sql_parts['ORDER BY'], $sql_parts['LIMIT']);

        $operators = [];
        foreach ($sql_parts as $operator => $query) {
            if ($query) {
                $operators[] = $operator . ' ' . $query;
            }
        }

        return 'SELECT COUNT(*) FROM (' . implode(' ', $operators) . ') AS coreui_count_tbl';
    }


    /**
     * Получение имени таблицы.
     * @return string|null
     */
    public function getTable():? string {

        $matches = [];
        preg_match('~^("[^"]+"|`[^`]+`|[a-zA-Z0-9_]+)~i', trim($this->sql['FROM']), $matches);

        return ! empty($matches[1]) ? trim($matches[1], '"`') : null;
    }


    /**
     * Получение псевдонима таблицы.
     * @return string|null
     */
    public function getTableAlias():? string {

        $alias   = null;
        $matches = [];
        preg_match(
            '~^(?:"[^"]+"|`[^`]+`|[a-zA-Z0-9_]+)\s+(?:AS|)\s*(?<alias>"[^"]+"|`[^`]+`|[a-zA-Z0-9_]+)~i',
            trim($this->sql['FROM']),
            $matches
        );


        if ( ! empty($matches['alias'])) {
            $alias = trim($matches['alias'], '"`');
        }

        return $alias;
    }


    /**
     * Сборка итогового SQL-запроса.
     * @return string
     */
    public function getSql(): string {

        $operators = [];
        foreach ($this->sql as $operator => $query) {
            if ($query) {
                $operators[] = $operator . ' ' . $query;
            }
        }

        $sql = implode(' ', $operators);

        if ( ! empty($this->sub_queries)) {
            foreach ($this->sub_queries as $hash => $query) {
                $sql = str_replace($hash, $query, $sql);
            }
        }

        return $sql;
    }


    /**
     * Разбор SQL-запроса на части.
     * @param string $sql Текст SQL запроса
     * @return void
     */
    private function parse(string $sql): void {

        $sub_queries = [];

        preg_match_all('~\(([^\(\)]*+(?:(?R)[^\(\)]*)*+)\)~i', $sql, $sub_queries);

        if ( ! empty($sub_queries[1])) {
            foreach ($sub_queries[1] as $sub_query) {
                if (preg_match('~[\(\s]*SELECT\s~i', $sub_query)) {
                    $query_hash = hash('crc32b', $sub_query);
                    $query_hash = "[{$query_hash}]";
                    $sql = str_replace($sub_query, $query_hash, $sql);
                    $this->sub_queries[$query_hash] = $sub_query;
                }
            }
        }

        if (preg_match('~([\s\)]UNION(?:\s+ALL|))~is', $sql)) {
            $this->sql['SELECT'] = '*';
            $this->sql['FROM'] = "({$sql}) AS tmp_tbl";

        } else {
            $select_match = array();
            preg_match('~^(?:\s*SELECT\s+)(.*?(?=\s+FROM\s+|\sORDER\s+BY\s|\sLIMIT\s|\sOFFSET\s|$))~is', $sql, $select_match);
            $this->sql['SELECT'] = ! empty($select_match[1]) ? $select_match[1] : '';

            $from_match = array();
            preg_match('~(?:\s+FROM\s+)(.*?(?=\sWHERE\s|\sGROUP\s+BY\s|\sORDER\s+BY\s|\sLIMIT\s|\sOFFSET\s|$))~is', $sql, $from_match);
            $this->sql['FROM'] = ! empty($from_match[1]) ? $from_match[1] : '';

            $where_match = array();
            preg_match('~(?:\s+WHERE\s+)(.*?(?=\sGROUP\s+BY\s|\sORDER\s+BY\s|\sLIMIT\s|\sOFFSET\s|$))~is', $sql, $where_match);
            $this->sql['WHERE'] = ! empty($where_match[1]) ? $where_match[1] : '';

            $group_by_match = array();
            preg_match('~(?:\s+GROUP\s+BY\s+)(.*?(?=\sHAVING\s|\sORDER\s+BY\s|\sLIMIT\s|\sOFFSET\s|$))~is', $sql, $group_by_match);
            $this->sql['GROUP BY'] = ! empty($group_by_match[1]) ? $group_by_match[1] : '';

            $having_match = array();
            preg_match('~(?:\s+HAVING\s+)(.*?(?=\sORDER\s+BY\s|\sLIMIT\s|\sOFFSET\s|$))~is', $sql, $having_match);
            $this->sql['HAVING'] = ! empty($having_match[1]) ? $having_match[1] : '';

            $order_by_match = array();
            preg_match('~(?:\s+ORDER\s+BY\s+)(.*?(?=\sLIMIT\s|\sOFFSET\s|$))~is', $sql, $order_by_match);
            $this->sql['ORDER BY'] = ! empty($order_by_match[1]) ? $order_by_match[1] : '';

            $limit_match = array();
            preg_match('~(?:\s+LIMIT\s+)(.*)~is', $sql, $limit_match);
            $limit = ! empty($limit_match[1]) ? trim($limit_match[1]) : '';

            // Приводим MySQL-синтаксис LIMIT offset, count к PostgreSQL LIMIT count OFFSET offset
            if (preg_match('~^(\d+)\s*,\s*(\d+)$~', $limit, $matches_limit)) {
                $limit = "{$matches_limit[2]} OFFSET {$matches_limit[1]}";
            }

            $this->sql['LIMIT'] = $limit;
        }
    }
}
