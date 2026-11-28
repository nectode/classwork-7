<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

class BaseModel
{
    protected static string $table = 'base';

    // позднее статическое связывание
    public static function getTable(): string
    {
        return static::$table;
    }

    // для сравнения: self:: всегда указывает на BaseModel
    public static function getTableSelf(): string
    {
        return self::$table;
    }
}

class User extends BaseModel
{
    protected static string $table = 'users';
}

class Order extends BaseModel
{
    protected static string $table = 'orders';
}

echo "<h2>Задание 4. self:: и static::</h2>";
echo '<h3>static::$table</h3>';
echo 'User::getTable() = ' . User::getTable() . "<br>\n";
echo 'Order::getTable() = ' . Order::getTable() . "<br>\n";
echo 'BaseModel::getTable() = ' . BaseModel::getTable() . "<br>\n";

echo '<h3>self::$table (после замены)</h3>';
echo 'User::getTableSelf() = ' . User::getTableSelf() . "<br>\n";
echo 'Order::getTableSelf() = ' . Order::getTableSelf() . "<br>\n";
echo 'BaseModel::getTableSelf() = ' . BaseModel::getTableSelf() . "<br>\n";

echo "<p><b>Вывод:</b> self:: привязан к классу, в котором написан метод (BaseModel), "
   . "поэтому всегда даёт 'base'. static:: определяется во время выполнения по классу, "
   . "через который вызвали метод, поэтому User даёт 'users', а Order — 'orders'.</p>";
