<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

class MathHelper
{
    public static float $pi = 3.14159;

    public static function add(float $a, float $b): float { return $a + $b; }
    public static function subtract(float $a, float $b): float { return $a - $b; }
    public static function multiply(float $a, float $b): float { return $a * $b; }

    public static function divide(float $a, float $b): float
    {
        if ($b == 0) {
            throw new DivisionByZeroError('Деление на ноль невозможно');
        }
        return $a / $b;
    }

    public static function circleArea(float $r): float
    {
        return self::$pi * $r ** 2;
    }
}

echo "<h2>Задание 2. MathHelper</h2>";
echo 'add(10, 5) = ' . MathHelper::add(10, 5) . "<br>\n";
echo 'subtract(10, 5) = ' . MathHelper::subtract(10, 5) . "<br>\n";
echo 'multiply(10, 5) = ' . MathHelper::multiply(10, 5) . "<br>\n";
echo 'divide(10, 4) = ' . MathHelper::divide(10, 4) . "<br>\n";
echo 'pi = ' . MathHelper::$pi . "<br>\n";
echo 'circleArea(2) = ' . MathHelper::circleArea(2) . "<br>\n";

try {
    echo MathHelper::divide(10, 0);
} catch (DivisionByZeroError $e) {
    echo 'divide(10, 0): ошибка — ' . htmlspecialchars($e->getMessage()) . "<br>\n";
}
