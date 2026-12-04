<?php
namespace CoreUI\Table;

use CoreUI\Table\Adapters\Postgres\Search;
use CoreUI\Table\Adapters\Postgres\Search\Between;
use CoreUI\Table\Adapters\Postgres\Search\Custom;
use CoreUI\Table\Adapters\Postgres\Search\DateRange;
use CoreUI\Table\Adapters\Postgres\Search\Equal;
use CoreUI\Table\Adapters\Postgres\Search\FullText;
use CoreUI\Table\Adapters\Postgres\Search\Greater;
use CoreUI\Table\Adapters\Postgres\Search\GreaterOrEqual;
use CoreUI\Table\Adapters\Postgres\Search\In;
use CoreUI\Table\Adapters\Postgres\Search\IsNull;
use CoreUI\Table\Adapters\Postgres\Search\Less;
use CoreUI\Table\Adapters\Postgres\Search\LessOrEqual;
use CoreUI\Table\Adapters\Postgres\Search\Like;
use CoreUI\Table\Adapters\Postgres\Search\NotEqual;
use CoreUI\Table\Adapters\Postgres\Search\NotIn;
use CoreUI\Table\Adapters\Postgres\Select;


/**
 * Адаптер PostgreSQL.
 */
class Postgres extends \CoreUI\Table\Abstract\PDO {


    /**
     * Создание разборщика SQL для PostgreSQL.
     * @param string $query
     * @return object
     */
    protected function createSelect(string $query): object {

        return new Select($query);
    }


    /**
     * Получение базового класса PostgreSQL-фильтров.
     * @return string
     */
    protected function getSearchClass(): string {

        return Search::class;
    }


    /**
     * Получение фильтра ILIKE.
     * @return Like
     */
    public function getSearchLike(): Like {

        return new Like();
    }


    /**
     * Получение фильтра равенства.
     * @return Equal
     */
    public function getSearchEqual(): Equal {

        return new Equal();
    }


    /**
     * Получение фильтра IN.
     * @return In
     */
    public function getSearchIn(): In {

        return new In();
    }


    /**
     * Получение фильтра BETWEEN.
     * @return Between
     */
    public function getSearchBetween(): Between {

        return new Between();
    }


    /**
     * Получение фильтра с произвольным SQL.
     * @return Custom
     */
    public function getSearchCustom(): Custom {

        return new Custom();
    }


    /**
     * Получение фильтра «не равно».
     * @return NotEqual
     */
    public function getSearchNotEqual(): NotEqual {

        return new NotEqual();
    }


    /**
     * Получение фильтра «не входит в список».
     * @return NotIn
     */
    public function getSearchNotIn(): NotIn {

        return new NotIn();
    }


    /**
     * Получение фильтра NULL-значений.
     * @return IsNull
     */
    public function getSearchIsNull(): IsNull {

        return new IsNull();
    }


    /**
     * Получение фильтра «больше».
     * @return Greater
     */
    public function getSearchGreater(): Greater {

        return new Greater();
    }


    /**
     * Получение фильтра «меньше».
     * @return Less
     */
    public function getSearchLess(): Less {

        return new Less();
    }


    /**
     * Получение фильтра «больше или равно».
     * @return GreaterOrEqual
     */
    public function getSearchGreaterOrEqual(): GreaterOrEqual {

        return new GreaterOrEqual();
    }


    /**
     * Получение фильтра «меньше или равно».
     * @return LessOrEqual
     */
    public function getSearchLessOrEqual(): LessOrEqual {

        return new LessOrEqual();
    }


    /**
     * Получение фильтра диапазона дат.
     * @return DateRange
     */
    public function getSearchDateRange(): DateRange {

        return new DateRange();
    }


    /**
     * Получение полнотекстового фильтра.
     * @return FullText
     */
    public function getSearchFullText(): FullText {

        return new FullText();
    }


    /**
     * Приблизительное количество строк из плана запроса.
     * EXPLAIN в PostgreSQL не принимает плейсхолдеры, поэтому
     * оценка выполняется только для запросов без параметров.
     * @param object $select
     * @return int
     */
    protected function estimateTotal(object $select): int {

        if ( ! empty($this->query_params)) {
            return 0;
        }

        $total   = 0;
        $explain = $this->fetchAll("EXPLAIN (FORMAT JSON) {$select->getSql()}");

        foreach ($explain as $value) {
            $plan = json_decode((string)current($value), true);

            if (isset($plan[0]['Plan']['Plan Rows'])) {
                $total = max($total, (int)$plan[0]['Plan']['Plan Rows']);
            }
        }

        return $total;
    }
}
