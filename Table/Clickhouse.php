<?php
namespace CoreUI\Table;

use CoreUI\Table\Adapters\Clickhouse\Search\FullText as ClickhouseFullText;
use CoreUI\Table\Adapters\Clickhouse\Select;
use CoreUI\Table\Adapters\Postgres\Search;
use CoreUI\Table\Adapters\Postgres\Search\Between;
use CoreUI\Table\Adapters\Postgres\Search\Custom;
use CoreUI\Table\Adapters\Postgres\Search\DateRange;
use CoreUI\Table\Adapters\Postgres\Search\Equal;
use CoreUI\Table\Adapters\Postgres\Search\Greater;
use CoreUI\Table\Adapters\Postgres\Search\GreaterOrEqual;
use CoreUI\Table\Adapters\Postgres\Search\In;
use CoreUI\Table\Adapters\Postgres\Search\IsNull;
use CoreUI\Table\Adapters\Postgres\Search\Less;
use CoreUI\Table\Adapters\Postgres\Search\LessOrEqual;
use CoreUI\Table\Adapters\Postgres\Search\Like;
use CoreUI\Table\Adapters\Postgres\Search\NotEqual;
use CoreUI\Table\Adapters\Postgres\Search\NotIn;


/**
 * Адаптер ClickHouse.
 *
 * Требуется PDO-совместимый драйвер ClickHouse.
 */
class Clickhouse extends \CoreUI\Table\Abstract\PDO {


    /**
     * Создание разборщика SQL для ClickHouse.
     * @param string $query
     * @return object
     */
    protected function createSelect(string $query): object {

        return new Select($query);
    }


    /**
     * ClickHouse использует фильтры PostgreSQL-семейства (ILIKE, BETWEEN, IN).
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
     * Получение полнотекстового фильтра ClickHouse.
     * @return ClickhouseFullText
     */
    public function getSearchFullText(): ClickhouseFullText {

        return new ClickhouseFullText();
    }
}
