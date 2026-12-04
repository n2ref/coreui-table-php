<?php
namespace CoreUI\Table;

use CoreUI\Table\Adapters\Mysql\Search;
use CoreUI\Table\Adapters\Mysql\Search\Between;
use CoreUI\Table\Adapters\Mysql\Search\Custom;
use CoreUI\Table\Adapters\Mysql\Search\DateRange;
use CoreUI\Table\Adapters\Mysql\Search\Equal;
use CoreUI\Table\Adapters\Mysql\Search\FullText;
use CoreUI\Table\Adapters\Mysql\Search\Greater;
use CoreUI\Table\Adapters\Mysql\Search\GreaterOrEqual;
use CoreUI\Table\Adapters\Mysql\Search\In;
use CoreUI\Table\Adapters\Mysql\Search\IsNull;
use CoreUI\Table\Adapters\Mysql\Search\Less;
use CoreUI\Table\Adapters\Mysql\Search\LessOrEqual;
use CoreUI\Table\Adapters\Mysql\Search\Like;
use CoreUI\Table\Adapters\Mysql\Search\NotEqual;
use CoreUI\Table\Adapters\Mysql\Search\NotIn;
use CoreUI\Table\Adapters\Mysql\Select;


/**
 * Адаптер MySQL.
 */
class Mysql extends \CoreUI\Table\Abstract\PDO {


    /**
     * Создание разборщика SQL для MySQL.
     * @param string $query
     * @return object
     */
    protected function createSelect(string $query): object {

        return new Select($query);
    }


    /**
     * Получение базового класса MySQL-фильтров.
     * @return string
     */
    protected function getSearchClass(): string {

        return Search::class;
    }


    /**
     * Получение фильтра LIKE.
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
     * Приблизительное количество строк из плана запроса
     * @param object $select
     * @return int
     */
    protected function estimateTotal(object $select): int {

        $total   = 0;
        $explain = $this->fetchAll("EXPLAIN {$select->getSql()}", $this->query_params);

        foreach ($explain as $value) {
            if (isset($value['rows'])) {
                $total = max($total, (int)$value['rows']);
            }
        }

        return $total;
    }
}
