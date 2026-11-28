<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

class Product
{
    public static int $total = 0;

    public function __construct(private string $name)
    {
        self::$total++;
    }

    public static function getTotal(): int
    {
        return self::$total;
    }
}

echo "<h2>Задание 1. Счётчик объектов</h2>";

$products = [];
foreach (['Мышь', 'Клавиатура', 'Монитор', 'Наушники', 'Веб-камера'] as $name) {
    $products[] = new Product($name);
}

// Обращение к счётчику без единого объекта
echo 'Товаров создано: ' . Product::getTotal() . "<br>\n";

echo 'До unset(): ' . Product::getTotal() . "<br>\n";
unset($products[2]);
echo 'После unset(): ' . Product::getTotal() . "<br>\n";

echo "<p><b>Пояснение:</b> статическое свойство принадлежит классу, а не объектам. "
   . "Счётчик увеличивается только в конструкторе, а unset() лишь удаляет объект из памяти "
   . "и никак не изменяет \$total. Чтобы счётчик уменьшался, нужно добавить деструктор "
   . "<code>__destruct() { self::\$total--; }</code>.</p>";
