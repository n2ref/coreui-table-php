# coreui-table (PHP)

Набор PHP-классов для подготовки данных таблицы CoreUI: сортировка, поиск,
пагинация и упаковка строк в JSON-совместимый массив.

Фасадных классов три, все лежат в корне пространства имён `CoreUI\Table`:

| Класс | Назначение |
| --- | --- |
| `CoreUI\Table\Mysql` | выборка из MySQL через PDO |
| `CoreUI\Table\Postgres` | выборка из PostgreSQL через PDO |
| `CoreUI\Table\Sqlite` | выборка из SQLite через PDO |
| `CoreUI\Table\Clickhouse` | выборка из ClickHouse через PDO-совместимый драйвер |
| `CoreUI\Table\Data` | выборка из готового массива |

Единого класса `Table` нет: приложение выбирает нужный адаптер само.

## Структура пакета

```
Table/
  Data.php                 # фасад массива данных
  Mysql.php                # фасад MySQL
  Postgres.php             # фасад PostgreSQL
  Sqlite.php               # фасад SQLite
  Clickhouse.php           # фасад ClickHouse
  Record.php               # строка результата
  Cell.php                 # ячейка строки
  Exception.php
  Abstract/                # общие базовые классы
    Adapter.php
    PDO.php
    Column.php
    Control.php
    Filter.php
    Search.php
  Adapters/                # реализации для конкретного источника
    Data/{Search.php, Search/*}
    Mysql/{Select.php, Search.php, Search/*}
    Postgres/{Select.php, Search.php, Search/*}
    Sqlite/{Select.php, Search/FullText.php}
    Clickhouse/{Select.php, Search/FullText.php}
  Trait/Attributes.php
```

PSR-4: `CoreUI\Table\` → `Table/`.

## Установка

```bash
composer require n2ref/coreui-table
```

Требуется PHP 8.2+.

## Данные из массива

```php
use CoreUI\Table\Data;

$table = new Data();

$table->setPage((int)($_GET['page'] ?? 1), (int)($_GET['count'] ?? 25));

if ( ! empty($_GET['sort']) && is_array($_GET['sort'])) {
    $table->setSort($_GET['sort'], ['login', 'name', 'date_created']);
}

if ( ! empty($_GET['search']) && is_array($_GET['search'])) {
    $table->setSearch($_GET['search'], [
        'email'        => $table->getSearchText(),
        'date_created' => $table->getSearchDate(),
        'is_active_sw' => $table->getSearchEqual(),
        'group'        => $table->getSearchIn(),
        'score'        => $table->getSearchNumber(),
    ]);
}

$table->setData([
    ['id' => 1, 'login' => 'admin', 'name' => 'Administrator', 'email' => 'admin@mail.com', 'is_active_sw' => 'Y'],
    ['id' => 2, 'login' => 'user1', 'name' => 'User 1',        'email' => 'user1@mail.com', 'is_active_sw' => 'Y'],
    ['id' => 3, 'login' => 'user2', 'name' => 'User 2',        'email' => 'user2@mail.com', 'is_active_sw' => 'N'],
]);

foreach ($table->fetchRecords() as $record) {
    $record->name = "{$record->last_name} {$record->first_name}";
    $record->cell('name')->setAttr('class', 'fw-bold');

    if ($record->login === 'admin') {
        $record->setAttr('class', 'table-warning');
    }
}

return $table->getResult();
```

`getResult()` возвращает:

```php
[
    'total'   => 3,
    'records' => [
        ['id' => 1, 'login' => 'admin', 'name' => 'Administrator', '_meta' => [...]],
        // ...
    ],
]
```

## MySQL / PostgreSQL

```php
use CoreUI\Table\Mysql;

$table = new Mysql($pdo);                 // PDO можно передать позже: setConnection()
$table->setCalcTotal($table::CALC_ALL);   // CALC_NONE | CALC_ALL | CALC_ROUND
$table->setPage((int)($_GET['page'] ?? 1), (int)($_GET['count'] ?? 25));

if ( ! empty($_GET['sort']) && is_array($_GET['sort'])) {
    $table->setSort($_GET['sort'], [
        'login'        => 'u.login',
        'name'         => 'u.name',
        'date_created' => 'u.date_created',
    ]);
}

if ( ! empty($_GET['search']) && is_array($_GET['search'])) {
    $table->setSearch($_GET['search'], [
        'email'        => $table->getSearchLike()->setField('u.email'),
        'date_created' => $table->getSearchBetween()->setField('u.date_created'),
        'is_active_sw' => $table->getSearchEqual()->setField('u.is_active_sw'),
        'role'         => $table->getSearchIn()->setField('u.role'),
        'login_name'   => $table->getSearchCustom()->setField(
            "(u.login LIKE %?% OR CONCAT_WS(' ', u.first_name, u.last_name) LIKE %?%)"
        ),
    ]);
}

$table->setQuery("
    SELECT u.id,
           u.login,
           u.first_name,
           u.last_name,
           u.email,
           u.date_created,
           u.is_active_sw
    FROM users AS u
    WHERE u.id_deleted = ?
", ['N']);

foreach ($table->fetchRecords() as $record) {
    $record->name = "{$record->last_name} {$record->first_name}";
}

return $table->getResult();
```

Для PostgreSQL используется тот же код с `CoreUI\Table\Postgres`.

Фильтры удобнее получать через адаптер, а не создавать вручную:

```php
$table->setSearch($_GET['search'], [
    'email' => $table->getSearchLike()->setField('u.email'),
    'role'  => $table->getSearchIn()->setField('u.role'),
]);
```

Доступные фильтры:

| Адаптер | Методы |
| --- | --- |
| `Mysql`, `Sqlite` | `getSearchLike()`, `getSearchEqual()`, `getSearchNotEqual()`, `getSearchIn()`, `getSearchNotIn()`, `getSearchBetween()`, `getSearchDateRange()`, `getSearchGreater()`, `getSearchGreaterOrEqual()`, `getSearchLess()`, `getSearchLessOrEqual()`, `getSearchIsNull()`, `getSearchFullText()`, `getSearchCustom()` |
| `Postgres`, `Clickhouse` | те же методы; `getSearchLike()` использует `ILIKE`, `getSearchFullText()` — `to_tsvector/plainto_tsquery` (PostgreSQL) или `ILIKE` (ClickHouse) |
| `Data` | `getSearchText()`, `getSearchNumber()`, `getSearchDate()`, `getSearchDatetime()`, `getSearchDateMonth()`, `getSearchDateRange()`, `getSearchEqual()`, `getSearchNotEqual()`, `getSearchIn()`, `getSearchNotIn()`, `getSearchGreater()`, `getSearchGreaterOrEqual()`, `getSearchLess()`, `getSearchLessOrEqual()`, `getSearchIsNull()`, `getSearchFullText()` |

`getSearchIsNull()` принимает `true` для `IS NULL` и `false` для `IS NOT NULL`.
`getSearchDateRange()` принимает массив `['start' => ..., 'end' => ...]`.

### Примеры новых фильтров

SQL-адаптеры (`Mysql`, `Postgres`, `Sqlite`, `Clickhouse`):

```php
$table->setSearch($_GET['search'] ?? [], [
    'login_not'   => $table->getSearchNotEqual()->setField('u.login'),
    'role_not'    => $table->getSearchNotIn()->setField('u.role'),
    'deleted_at'  => $table->getSearchIsNull()->setField('u.deleted_at'),
    'score_from'  => $table->getSearchGreater()->setField('u.score'),
    'score_to'    => $table->getSearchLess()->setField('u.score'),
    'rating'      => $table->getSearchGreaterOrEqual()->setField('u.rating'),
    'discount'    => $table->getSearchLessOrEqual()->setField('u.discount'),
    'period'      => $table->getSearchDateRange()->setField('u.date_created'),
    'search_text' => $table->getSearchFullText()->setField('u.title'),
]);
```

Соответствующий `$_GET['search']`:

```php
[
    'login_not'   => 'admin',
    'role_not'    => ['guest', 'banned'],
    'deleted_at'  => true,                 // IS NULL; false — IS NOT NULL
    'score_from'  => 10,
    'score_to'    => 100,
    'rating'      => 4,
    'discount'    => 50,
    'period'      => ['start' => '2024-01-01', 'end' => '2024-12-31'],
    'search_text' => 'coreui',
]
```

`Data`-адаптер — те же фильтры, поле подставляется автоматически по ключу:

```php
$table->setSearch($_GET['search'] ?? [], [
    'login'        => $table->getSearchNotEqual(),
    'role'         => $table->getSearchNotIn(),
    'deleted_at'   => $table->getSearchIsNull(),
    'score'        => $table->getSearchGreater(),
    'rating'       => $table->getSearchGreaterOrEqual(),
    'discount'     => $table->getSearchLessOrEqual(),
    'date_created' => $table->getSearchDateRange(),
    'name'         => $table->getSearchFullText(),
]);
```

`getSearchFullText()` в SQL-адаптерах использует:

| Адаптер | Условие |
| --- | --- |
| MySQL | `MATCH(field) AGAINST (value IN BOOLEAN MODE)` |
| PostgreSQL | `to_tsvector(field) @@ plainto_tsquery(value)` |
| SQLite | `field LIKE '%value%'` |
| ClickHouse | `field ILIKE '%value%'` |

## SQLite

SQLite-адаптер использует MySQL-семейство фильтров и синтаксис
`LIMIT n OFFSET m`.

```php
use CoreUI\Table\Sqlite;

$table = new Sqlite($pdo);

$table->setPage((int)($_GET['page'] ?? 1), (int)($_GET['count'] ?? 25));
$table->setSearch($_GET['search'] ?? [], [
    'email' => $table->getSearchLike()->setField('email'),
    'role'  => $table->getSearchIn()->setField('role'),
]);
$table->setSort($_GET['sort'] ?? [], [
    'login' => 'login',
    'name'  => 'name',
]);
$table->setQuery('SELECT id, login, name, email, role FROM users WHERE deleted = ?', [0]);

return $table->getResult();
```

Для `CALC_ROUND` в SQLite используется выборка `page_count + 1` строк:
`EXPLAIN` SQLite не отдаёт точное количество строк.

## ClickHouse

ClickHouse-адаптер использует PostgreSQL-семейство фильтров (`ILIKE`,
`BETWEEN`, `IN`). Требуется PDO-совместимый драйвер ClickHouse.

```php
use CoreUI\Table\Clickhouse;

$table = new Clickhouse($pdo);

$table->setPage((int)($_GET['page'] ?? 1), (int)($_GET['count'] ?? 50));
$table->setSearch($_GET['search'] ?? [], [
    'login' => $table->getSearchLike()->setField('login'),
    'date'  => $table->getSearchBetween()->setField('date_created'),
]);
$table->setSort($_GET['sort'] ?? [], [
    'date_created' => 'date_created',
]);
$table->setQuery('SELECT id, login, date_created FROM users WHERE deleted = 0');

return $table->getResult();
```

ClickHouse не даёт дешёвой оценки количества строк для произвольного
запроса, поэтому `CALC_ROUND` работает как выборка `page_count + 1`
без `EXPLAIN`.

### Особенности адаптеров PDO

- `setPage($page, $page_count)`: `$page` начинается с `1`, `$page_count = 0`
  отключает постраничную выборку.
- `setSort($sort_data, $sort_fields)`: `$sort_fields` — карта
  `поле => SQL-выражение`.
- `setSearch($search_data, $search_fields)`: объекты фильтров клонируются,
  поэтому один экземпляр можно безопасно передавать в несколько таблиц.
- `setCalcTotal()`:
  - `CALC_ALL` — точное количество отдельным `COUNT(*)`;
  - `CALC_ROUND` — приблизительная оценка по `EXPLAIN`, без отдельного count;
  - `CALC_NONE` — без оценки (по умолчанию).
- Значения фильтров экранируются через `PDO::quote()`, имена полей берутся
  из конфигурации приложения.

## Строки и ячейки

`Record` реализует `Iterator` и доступ к полям через свойства:

```php
$record->login;                    // значение ячейки
$record->login = 'root';           // изменить значение
$record->cell('login')->setAttr('class', 'text-nowrap');
$record->limitFields(['id', 'login']);
$record->toArray();                // value + _meta
```

`Cell` хранит значение и атрибуты:

```php
$cell = $record->cell('name');
$cell->setValue('Admin');
$cell->setShow(false);
$cell->setAttributes(['class' => 'fw-bold', 'data-role' => 'name']);
```

## Тесты

```bash
composer install
composer test
```

Unit-тесты не требуют базы данных: PDO-адаптер тестируется через подмену
выборки в анонимном наследнике, SQL-парсеры и адаптер массива — напрямую.
