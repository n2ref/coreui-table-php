<?php
namespace CoreUI\Table;

use CoreUI\Table\Adapters\Data\Search as DataSearch;
use CoreUI\Table\Adapters\Data\Search\Date as SearchDate;
use CoreUI\Table\Adapters\Data\Search\DateMonth as SearchDateMonth;
use CoreUI\Table\Adapters\Data\Search\DateRange as SearchDateRange;
use CoreUI\Table\Adapters\Data\Search\Datetime as SearchDatetime;
use CoreUI\Table\Adapters\Data\Search\Equal as SearchEqual;
use CoreUI\Table\Adapters\Data\Search\FullText as SearchFullText;
use CoreUI\Table\Adapters\Data\Search\Greater as SearchGreater;
use CoreUI\Table\Adapters\Data\Search\GreaterOrEqual as SearchGreaterOrEqual;
use CoreUI\Table\Adapters\Data\Search\In as SearchIn;
use CoreUI\Table\Adapters\Data\Search\IsNull as SearchIsNull;
use CoreUI\Table\Adapters\Data\Search\Less as SearchLess;
use CoreUI\Table\Adapters\Data\Search\LessOrEqual as SearchLessOrEqual;
use CoreUI\Table\Adapters\Data\Search\NotEqual as SearchNotEqual;
use CoreUI\Table\Adapters\Data\Search\NotIn as SearchNotIn;
use CoreUI\Table\Adapters\Data\Search\Number as SearchNumber;
use CoreUI\Table\Adapters\Data\Search\Text as SearchText;


/**
 * Адаптер для работы с массивом данных.
 */
class Data extends \CoreUI\Table\Abstract\Adapter {

    private array $data = [];


    /**
     * Установка массива данных и сброс результатов выборки.
     * @param array $data
     * @return $this
     */
    public function setData(array $data): self {

        $this->data       = $data;
        $this->is_fetched = false;
        $this->records    = [];
        $this->total_count = 0;

        return $this;
    }


    /**
     * Получение данных.
     * @return Record[]
     */
    public function fetchRecords(): array {

        if ($this->is_fetched) {
            return $this->records;
        }

        $this->is_fetched = true;

        $data = $this->data;

        if ( ! empty($this->search)) {
            $data = $this->searchData($data, $this->search);
        }

        if ( ! empty($this->sort)) {
            $data = $this->sortRecords($data, $this->sort);
        }


        $this->total_count = count($data);
        $this->records     = [];


        $page_count = (int)$this->page_count;

        if ($page_count > 0) {
            $offset = ($this->page - 1) * $page_count;
            $data   = array_slice($data, $offset, $page_count);
        }


        foreach ($data as $row) {
            if (is_array($row)) {
                $this->records[] = new Record($row);
            }
        }

        return $this->records;
    }


    /**
     * Установка сортировки
     * @param array $sort_data
     * @param array $sort_fields
     * @return self
     */
    public function setSort(array $sort_data, array $sort_fields = []): self {

        $this->sort = [];

        foreach ($sort_data as $sort) {

            if (is_array($sort) &&
                ! empty($sort['field']) &&
                is_string($sort['field']) &&
                ! empty($sort['order']) &&
                is_string($sort['order']) &&
                (empty($sort_fields) || in_array($sort['field'], $sort_fields, true)) &&
                in_array(strtolower($sort['order']), ['asc', 'desc'], true)
            ) {
                $this->sort[] = [
                    'field' => $sort['field'],
                    'order' => strtolower($sort['order'])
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

        foreach ($search_data as $search_field => $search_value) {

            if ( ! (is_scalar($search_value) || is_array($search_value))) {
                continue;
            }

            if ( ! isset($search_fields[$search_field]) ||
                ! $search_fields[$search_field] instanceof DataSearch
            ) {
                continue;
            }

            $search = clone $search_fields[$search_field];

            $this->search[$search_field] = $search
                ->setField($search_field)
                ->setValue($search_value);
        }

        return $this;
    }


    /**
     * Получение экземпляра текстового фильтра
     * @return SearchText
     */
    public function getSearchText(): SearchText {

        return new SearchText();
    }


    /**
     * Получение экземпляра числового фильтра
     * @return SearchNumber
     */
    public function getSearchNumber(): SearchNumber {

        return new SearchNumber();
    }


    /**
     * Получение экземпляра фильтра даты
     * @return SearchDate
     */
    public function getSearchDate(): SearchDate {

        return new SearchDate();
    }


    /**
     * Получение экземпляра фильтра даты и времени
     * @return SearchDatetime
     */
    public function getSearchDatetime(): SearchDatetime {

        return new SearchDatetime();
    }


    /**
     * Получение экземпляра фильтра месяца
     * @return SearchDateMonth
     */
    public function getSearchDateMonth(): SearchDateMonth {

        return new SearchDateMonth();
    }


    /**
     * Получение экземпляра фильтра равенства
     * @return SearchEqual
     */
    public function getSearchEqual(): SearchEqual {

        return new SearchEqual();
    }


    /**
     * Получение экземпляра фильтра IN
     * @return SearchIn
     */
    public function getSearchIn(): SearchIn {

        return new SearchIn();
    }


    /**
     * Получение экземпляра фильтра «не равно»
     * @return SearchNotEqual
     */
    public function getSearchNotEqual(): SearchNotEqual {

        return new SearchNotEqual();
    }


    /**
     * Получение экземпляра фильтра «не входит в список»
     * @return SearchNotIn
     */
    public function getSearchNotIn(): SearchNotIn {

        return new SearchNotIn();
    }


    /**
     * Получение экземпляра фильтра NULL-значений
     * @return SearchIsNull
     */
    public function getSearchIsNull(): SearchIsNull {

        return new SearchIsNull();
    }


    /**
     * Получение экземпляра фильтра «больше»
     * @return SearchGreater
     */
    public function getSearchGreater(): SearchGreater {

        return new SearchGreater();
    }


    /**
     * Получение экземпляра фильтра «меньше»
     * @return SearchLess
     */
    public function getSearchLess(): SearchLess {

        return new SearchLess();
    }


    /**
     * Получение экземпляра фильтра «больше или равно»
     * @return SearchGreaterOrEqual
     */
    public function getSearchGreaterOrEqual(): SearchGreaterOrEqual {

        return new SearchGreaterOrEqual();
    }


    /**
     * Получение экземпляра фильтра «меньше или равно»
     * @return SearchLessOrEqual
     */
    public function getSearchLessOrEqual(): SearchLessOrEqual {

        return new SearchLessOrEqual();
    }


    /**
     * Получение экземпляра фильтра диапазона дат
     * @return SearchDateRange
     */
    public function getSearchDateRange(): SearchDateRange {

        return new SearchDateRange();
    }


    /**
     * Получение экземпляра полнотекстового фильтра
     * @return SearchFullText
     */
    public function getSearchFullText(): SearchFullText {

        return new SearchFullText();
    }


    /**
     * Поиск
     * @param array $data
     * @param array $search_items
     * @return array
     */
    private function searchData(array $data, array $search_items): array {

        foreach ($data as $key => $row) {

            if ( ! is_array($row)) {
                unset($data[$key]);
                continue;
            }

            foreach ($search_items as $field => $search) {

                if ( ! array_key_exists($field, $row)) {
                    unset($data[$key]);
                    continue 2;
                }

                if ($search instanceof DataSearch &&
                    ! $search->isSearchData($row[$field])
                ) {
                    unset($data[$key]);
                    continue 2;
                }
            }
        }

        return $data;
    }


    /**
     * Сортировка
     * @param array $data
     * @param array $sort_fields
     * @return array
     */
    private function sortRecords(array $data, array $sort_fields): array {

        $args = [];

        foreach ($sort_fields as $field) {

            if ( ! isset($field['field']) ||
                ! isset($field['order']) ||
                ! is_string($field['field']) ||
                ! is_string($field['order'])
            ) {
                continue;
            }

            $args[] = array_map(function($row) use($field) {
                return is_array($row) ? ($row[$field['field']] ?? null) : null;
            }, $data);

            $args[] = $field['order'] === 'asc' ? SORT_ASC : SORT_DESC;
            $args[] = $field['flag'] ?? SORT_REGULAR;
        }

        if (empty($args)) {
            return $data;
        }

        $args[] = &$data;

        call_user_func_array('array_multisort', $args);

        return $data;
    }
}
