<?php
namespace CoreUI\Table\Abstract;

use CoreUI\Table\Exception;
use CoreUI\Table\Record;


/**
 * Базовый адаптер для выборки данных через PDO.
 *
 * Наследники описывают только создание SQL-парсера и класс фильтра,
 * вся общая логика поиска, сортировки и пагинации находится здесь.
 */
abstract class PDO extends Adapter {

    public const CALC_NONE  = 'none';
    public const CALC_ALL   = 'all';
    public const CALC_ROUND = 'round';

    protected ?\PDO   $connection   = null;
    protected string  $query        = '';
    protected ?array  $query_params = null;
    protected ?string $query_result = null;
    protected string  $total_calc   = self::CALC_NONE;


    /**
     * Создание PDO-адаптера.
     * @param \PDO|null $connection
     */
    public function __construct(?\PDO $connection = null) {

        $this->connection = $connection;
    }


    /**
     * Создание объекта для разбора и модификации SQL запроса
     * @param string $query
     * @return object
     */
    abstract protected function createSelect(string $query): object;


    /**
     * Класс фильтра, который принимает адаптер
     * @return string
     */
    abstract protected function getSearchClass(): string;


    /**
     * Приблизительное количество строк по плану запроса.
     * По умолчанию не поддерживается.
     * @param object $select
     * @return int
     */
    protected function estimateTotal(object $select): int {

        return 0;
    }


    /**
     * Получение sql запроса который выполняется для получения данных
     * @return string|null
     */
    public function getQueryResult():? string {

        return $this->query_result;
    }


    /**
     * Установка обработчика для работы с базой
     * @param \PDO $connection
     * @return $this
     */
    public function setConnection(\PDO $connection): self {
        $this->connection = $connection;

        return $this;
    }


    /**
     * Получение обработчика для работы с базой
     * @return \PDO|null
     */
    public function getConnection():? \PDO {

        return $this->connection;
    }


    /**
     * Установка режима подсчёта количества строк.
     * @param string $calc_total
     * @return $this
     * @throws Exception
     */
    public function setCalcTotal(string $calc_total): self {

        if ( ! in_array($calc_total, [self::CALC_NONE, self::CALC_ALL, self::CALC_ROUND], true)) {
            throw new Exception('Incorrect calc_total param');
        }

        $this->total_calc = $calc_total;

        return $this;
    }


    /**
     * Установка базового запроса для получения данных из базы
     * @param string     $query
     * @param array|null $params
     * @return $this
     */
    public function setQuery(string $query, ?array $params = null): self {

        $this->query        = $query;
        $this->query_params = $params;
        return $this;
    }


    /**
     * Получение количества
     * @return int
     */
    public function getTotalCount(): int {

        return $this->total_count;
    }


    /**
     * Установка сортировки
     * @param array $sort_data
     * @param array $sort_fields
     * @return self
     */
    public function setSort(array $sort_data, array $sort_fields): self {

        $this->sort = [];

        foreach ($sort_data as $sort) {

            if (is_array($sort) &&
                 ! empty($sort['field']) &&
                 ! empty($sort['order']) &&
                isset($sort_fields[$sort['field']]) &&
                is_string($sort_fields[$sort['field']]) &&
                is_string($sort['order']) &&
                in_array(strtolower($sort['order']), ['asc', 'desc'], true)
            ) {
                $this->sort[$sort['field']] = [
                    'order' => strtolower($sort['order']),
                    'query' => $sort_fields[$sort['field']],
                ];
            }
        }

        return $this;
    }


    /**
     * Установка поиска
     * @param array $search_data
     * @param array $search_fields
     * @return self
     */
    public function setSearch(array $search_data, array $search_fields): self {

        $this->search = [];

        $search_class = $this->getSearchClass();

        foreach ($search_data as $search_field => $search_value) {

            if ( ! (is_string($search_value) || is_array($search_value) || is_numeric($search_value) || is_bool($search_value))) {
                continue;
            }

            if ( ! isset($search_fields[$search_field]) ||
                ! $search_fields[$search_field] instanceof $search_class
            ) {
                continue;
            }

            $search = clone $search_fields[$search_field];
            $search->setValue($search_value);

            if ( ! is_null($this->connection)) {
                $search->setConnection($this->connection);
            }

            $this->search[$search_field] = $search;
        }

        return $this;
    }


    /**
     * Получение данных из базы
     * @return Record[]
     * @throws Exception
     */
    public function fetchRecords(): array {

        if ( ! $this->is_fetched) {
            if (empty($this->connection)) {
                throw new Exception('Connection db not found');
            }

            if (empty($this->query)) {
                throw new Exception('Query not found');
            }

            $this->records    = $this->fetchData();
            $this->is_fetched = true;
        }

        return $this->records;
    }


    /**
     * Выборка данных с учетом поиска, сортировки и пагинации
     * @return Record[]
     */
    protected function fetchData(): array {

        $select = $this->createSelect($this->query);
        $this->applySearch($select);
        $this->applySort($select);


        $page_count = (int)$this->page_count;

        $records_per_page = $page_count === 0
            ? 0
            : ($this->total_calc === self::CALC_ROUND ? $page_count + 1 : $page_count);

        $offset = ((int)$this->page - 1) * $page_count;


        if ($this->total_calc === self::CALC_ROUND) {
            $this->total_count = max($this->total_count, $this->estimateTotal($select));

            if ($records_per_page > 0) {
                $select->setLimit($records_per_page, $offset);
            }
            $this->query_result = $select->getSql();

            $result       = $this->fetchAll($this->query_result, $this->query_params);
            $result_count = count($result);

            if ($page_count > 0 && $result_count > $page_count) {
                $this->total_count = $offset + $page_count;
                unset($result[array_key_last($result)]);

            } else {
                $this->total_count = $offset + $result_count;
            }

        } else {
            $count_select = $this->createSelect($this->query);
            $this->applySearch($count_select);

            $this->total_count = (int)$this->fetchOne($count_select->getCountSql(), $this->query_params);

            if ($records_per_page > 0) {
                $select->setLimit($records_per_page, $offset);
            }
            $this->query_result = $select->getSql();

            $result = $this->fetchAll($this->query_result, $this->query_params);
        }


        return $this->recordsFromRows($result);
    }


    /**
     * Добавление условий поиска в запрос
     * @param object $select
     * @return void
     */
    protected function applySearch(object $select): void {

        if (empty($this->search)) {
            return;
        }

        $search_class = $this->getSearchClass();

        foreach ($this->search as $search) {

            if ( ! $search instanceof $search_class) {
                continue;
            }

            if ( ! is_null($this->connection)) {
                $search->setConnection($this->connection);
            }

            $where = $search->getWhere();

            if ( ! is_null($where)) {
                $select->addWhere($where);
            }
        }
    }


    /**
     * Добавление сортировки в запрос
     * @param object $select
     * @return void
     */
    protected function applySort(object $select): void {

        if (empty($this->sort)) {
            return;
        }

        $order = [];

        foreach ($this->sort as $sort) {
            $order[] = "{$sort['query']} {$sort['order']}";
        }

        $select->setOrderBy(implode(', ', $order));
    }


    /**
     * Преобразование строк в объекты Record
     * @param array $result
     * @return Record[]
     */
    protected function recordsFromRows(array $result): array {

        $records = [];

        foreach ($result as $record) {
            if ($record instanceof Record) {
                $records[] = $record;

            } elseif (is_array($record)) {
                $records[] = new Record($record);
            }
        }

        return $records;
    }


    /**
     * Выполнение запроса и получение всех строк.
     * @param string     $query
     * @param array|null $params
     * @return array
     */
    protected function fetchAll(string $query, ?array $params = null): array {

        $sth = $this->connection->prepare($query);

        if ( ! is_null($params)) {
            foreach ($params as $name => $value) {
                $param = is_int($name) ? $name + 1 : $name;

                $type = match (true) {
                    is_int($value)  => \PDO::PARAM_INT,
                    is_bool($value) => \PDO::PARAM_BOOL,
                    is_null($value) => \PDO::PARAM_NULL,
                    default         => \PDO::PARAM_STR,
                };

                $sth->bindValue($param, $value, $type);
            }
        }

        $sth->execute();

        return $sth->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }


    /**
     * Выполнение запроса и получение первого значения.
     * @param string     $query
     * @param array|null $params
     * @return string|null
     */
    protected function fetchOne(string $query, ?array $params = null):? string {

        $result = $this->fetchAll($query, $params);

        return $result ? current(current($result)) : null;
    }
}
